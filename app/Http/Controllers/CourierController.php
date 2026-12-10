<?php

namespace App\Http\Controllers;

use App\Http\Requests\Courier\AddTrackingCheckpointRequest;
use App\Http\Requests\Courier\UpdateLocationRequest;
use App\Models\OrderTracking;
use App\Models\Transaction;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class CourierController extends Controller
{
    public function index(): View
    {
        $user = Auth::user();

        // If admin is inspecting courier view, let them view all or select a courier; if courier, strictly their own tasks
        $activeDeliveriesQuery = Transaction::with(['shippingMethod', 'details.product', 'trackings'])
            ->whereIn('order_status', ['packing', 'shipped'])
            ->where('payment_status', '!=', 'void');

        $completedTodayQuery = Transaction::with(['shippingMethod', 'details.product', 'trackings'])
            ->where('order_status', 'completed')
            ->whereDate('updated_at', Carbon::today());

        if ($user->isKurir()) {
            $activeDeliveriesQuery->where('courier_id', $user->id);
            $completedTodayQuery->where('courier_id', $user->id);
        }

        $activeDeliveries = $activeDeliveriesQuery->orderBy('created_at', 'desc')->get();
        $completedToday = $completedTodayQuery->orderBy('updated_at', 'desc')->get();

        return view('courier.index', compact('activeDeliveries', 'completedToday'));
    }

    public function updateLocation(UpdateLocationRequest $request): JsonResponse
    {
        $validated = $request->validated();
        $user = Auth::user();

        $transaction = Transaction::findOrFail($validated['transaction_id']);

        // Check courier authorization
        if ($user->isKurir() && $transaction->courier_id !== $user->id) {
            return response()->json(['success' => false, 'message' => 'Anda tidak ditugaskan pada pesanan ini.'], 403);
        }

        $lat = (float) $validated['latitude'];
        $lng = (float) $validated['longitude'];
        $note = $validated['status_note'] ?? 'Update posisi GPS kurir otomatis';

        $transaction->update([
            'current_lat' => $lat,
            'current_lng' => $lng,
            'last_location_updated_at' => Carbon::now(),
        ]);

        // Record tracking movement log
        OrderTracking::create([
            'transaction_id' => $transaction->id,
            'user_id' => $user->id,
            'status_title' => 'Kurir Dalam Perjalanan',
            'description' => $note,
            'latitude' => $lat,
            'longitude' => $lng,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Koordinat GPS kurir berhasil diperbarui.',
            'latitude' => $lat,
            'longitude' => $lng,
            'updated_at' => Carbon::now()->format('H:i:s'),
        ]);
    }

    public function addCheckpoint(AddTrackingCheckpointRequest $request): JsonResponse|RedirectResponse
    {
        $validated = $request->validated();
        $user = Auth::user();

        $transaction = Transaction::findOrFail($validated['transaction_id']);

        if ($user->isKurir() && $transaction->courier_id !== $user->id) {
            abort(403, 'Akses ditolak.');
        }

        if (! empty($validated['latitude']) && ! empty($validated['longitude'])) {
            $transaction->update([
                'current_lat' => $validated['latitude'],
                'current_lng' => $validated['longitude'],
                'last_location_updated_at' => Carbon::now(),
            ]);
        }

        OrderTracking::create([
            'transaction_id' => $transaction->id,
            'user_id' => $user->id,
            'status_title' => $validated['status_title'],
            'description' => $validated['description'],
            'latitude' => $validated['latitude'] ?? $transaction->current_lat,
            'longitude' => $validated['longitude'] ?? $transaction->current_lng,
        ]);

        if ($request->expectsJson()) {
            return response()->json(['success' => true, 'message' => 'Checkpoint berhasil ditambahkan!']);
        }

        return back()->with('success', 'Checkpoint pengiriman berhasil ditambahkan!');
    }

    public function completeDelivery(Request $request, Transaction $transaction): RedirectResponse
    {
        $user = Auth::user();
        if ($user->isKurir() && $transaction->courier_id !== $user->id) {
            abort(403, 'Akses ditolak.');
        }

        $validated = $request->validate([
            'receiver_note' => ['nullable', 'string', 'max:255'],
            'latitude' => ['nullable', 'numeric'],
            'longitude' => ['nullable', 'numeric'],
        ]);

        $transaction->update([
            'order_status' => 'completed',
            'current_lat' => $validated['latitude'] ?? $transaction->current_lat,
            'current_lng' => $validated['longitude'] ?? $transaction->current_lng,
            'last_location_updated_at' => Carbon::now(),
        ]);

        $note = $validated['receiver_note'] ?: 'Paket telah berhasil diserahkan kepada penerima di alamat tujuan.';

        OrderTracking::create([
            'transaction_id' => $transaction->id,
            'user_id' => $user->id,
            'status_title' => 'Pesanan Diterima',
            'description' => $note,
            'latitude' => $validated['latitude'] ?? $transaction->current_lat,
            'longitude' => $validated['longitude'] ?? $transaction->current_lng,
        ]);

        return back()->with('success', 'Pengiriman '.$transaction->invoice_number.' selesai!');
    }
}
