<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PublicTrackingController extends Controller
{
    public function index(Request $request): View
    {
        $invoice = trim((string) $request->query('invoice', ''));
        $transaction = null;
        $error = null;

        if ($invoice !== '') {
            $transaction = Transaction::where('invoice_number', $invoice)
                ->with(['shippingMethod', 'courier', 'details.product', 'trackings.user'])
                ->first();

            if (! $transaction) {
                $error = 'Nomor Invoice "'.$invoice.'" tidak ditemukan dalam database NiagaTrack.';
            }
        }

        return view('tracking.public', compact('transaction', 'invoice', 'error'));
    }

    public function apiLiveCoords(string $invoice): JsonResponse
    {
        $transaction = Transaction::where('invoice_number', $invoice)
            ->with(['courier', 'trackings' => fn ($q) => $q->orderBy('created_at', 'desc')])
            ->first();

        if (! $transaction) {
            return response()->json(['success' => false, 'message' => 'Invoice tidak ditemukan.'], 404);
        }

        return response()->json([
            'success' => true,
            'invoice_number' => $transaction->invoice_number,
            'order_status' => $transaction->order_status,
            'current_lat' => $transaction->current_lat ? (float) $transaction->current_lat : null,
            'current_lng' => $transaction->current_lng ? (float) $transaction->current_lng : null,
            'courier_name' => $transaction->courier?->name ?? 'Kurir NiagaTrack',
            'last_updated' => $transaction->last_location_updated_at ? $transaction->last_location_updated_at->diffForHumans() : 'Belum ada update GPS',
            'trackings' => $transaction->trackings->map(fn ($t) => [
                'id' => $t->id,
                'status_title' => $t->status_title,
                'description' => $t->description,
                'latitude' => $t->latitude ? (float) $t->latitude : null,
                'longitude' => $t->longitude ? (float) $t->longitude : null,
                'time' => $t->created_at->format('H:i'),
                'date' => $t->created_at->format('d M Y'),
                'datetime_human' => $t->created_at->diffForHumans(),
            ]),
        ]);
    }
}
