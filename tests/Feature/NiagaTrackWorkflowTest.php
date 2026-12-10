<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\ShippingMethod;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class NiagaTrackWorkflowTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected User $kasir;

    protected User $gudang;

    protected User $kurir;

    protected Category $category;

    protected Product $product;

    protected ShippingMethod $shippingMethod;

    protected function setUp(): void
    {
        parent::setUp();

        // Seed basic entities
        $this->admin = User::factory()->create([
            'username' => 'admin_test',
            'email' => 'admin@niagatrack.local',
            'role' => 'admin',
            'is_active' => true,
        ]);

        $this->kasir = User::factory()->create([
            'username' => 'kasir_test',
            'email' => 'kasir@niagatrack.local',
            'role' => 'kasir',
            'is_active' => true,
        ]);

        $this->gudang = User::factory()->create([
            'username' => 'gudang_test',
            'email' => 'gudang@niagatrack.local',
            'role' => 'gudang',
            'is_active' => true,
        ]);

        $this->kurir = User::factory()->create([
            'username' => 'kurir_test',
            'email' => 'kurir@niagatrack.local',
            'role' => 'kurir',
            'is_active' => true,
        ]);

        $this->category = Category::create([
            'name' => 'Sembako Test',
            'description' => 'Kategori bahan pokok',
        ]);

        $this->product = Product::create([
            'category_id' => $this->category->id,
            'sku' => 'TEST-BRS-01',
            'name' => 'Beras Pandan Wangi 5kg',
            'unit' => 'sak',
            'retail_price' => 70000,
            'wholesale_price' => 65000,
            'wholesale_min_qty' => 5,
            'stock' => 50,
            'min_stock_alert' => 10,
        ]);

        $this->shippingMethod = ShippingMethod::create([
            'name' => 'Kurir Internal NiagaTrack',
            'is_active' => true,
        ]);
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $response = $this->get('/dashboard');
        $response->assertRedirect('/login');
    }

    public function test_public_can_access_tracking_page_without_login(): void
    {
        $response = $this->get('/track-order');
        $response->assertStatus(200);
        $response->assertSee('Lacak Pengiriman Pesanan');
    }

    public function test_login_authenticates_and_redirects_based_on_role(): void
    {
        $response = $this->post('/login', [
            'login' => 'kasir_test',
            'password' => 'password',
        ]);

        $response->assertRedirect('/pos');
        $this->assertAuthenticatedAs($this->kasir);
    }

    public function test_rbac_prevents_kasir_from_accessing_admin_reports(): void
    {
        $this->actingAs($this->kasir);
        $response = $this->get('/reports');
        $response->assertStatus(403);
    }

    public function test_pos_checkout_with_auto_tier_pricing_and_stock_deduction(): void
    {
        $this->actingAs($this->kasir);

        // Buy 5 units to trigger wholesale tier
        $response = $this->postJson('/pos/checkout', [
            'customer_name' => 'Toko Barokah',
            'customer_phone' => '08123456789',
            'shipping_address' => 'Jl. Kebon Jeruk No. 10',
            'shipping_method_id' => $this->shippingMethod->id,
            'shipping_cost' => 10000,
            'discount' => 0,
            'payment_method' => 'cash',
            'payment_status' => 'paid',
            'items' => [
                [
                    'product_id' => $this->product->id,
                    'qty' => 5,
                ],
            ],
        ]);

        $response->assertStatus(200);
        $response->assertJson(['success' => true]);

        // Verify product stock was decremented from 50 to 45
        $this->product->refresh();
        $this->assertEquals(45, $this->product->stock);

        // Verify stock movement was recorded
        $this->assertDatabaseHas('stock_movements', [
            'product_id' => $this->product->id,
            'type' => 'out',
            'qty_change' => -5,
            'stock_before' => 50,
            'stock_after' => 45,
        ]);

        // Verify transaction detail price is wholesale price (65000)
        $this->assertDatabaseHas('transaction_details', [
            'product_id' => $this->product->id,
            'qty' => 5,
            'price_type' => 'wholesale',
            'unit_price' => 65000,
            'subtotal' => 325000,
        ]);

        // Grand Total: 325000 + 10000 = 335000
        $this->assertDatabaseHas('transactions', [
            'customer_name' => 'Toko Barokah',
            'grand_total' => 335000,
            'paid_amount' => 335000,
            'payment_status' => 'paid',
        ]);
    }

    public function test_warehouse_delivery_order_number_format_and_access(): void
    {
        $this->actingAs($this->gudang);

        $transaction = Transaction::create([
            'invoice_number' => 'INV-20261113-9999',
            'user_id' => $this->kasir->id,
            'customer_name' => 'PT Maju Bersama',
            'shipping_method_id' => $this->shippingMethod->id,
            'shipping_cost' => 15000,
            'subtotal' => 140000,
            'discount' => 0,
            'grand_total' => 155000,
            'paid_amount' => 155000,
            'payment_method' => 'transfer',
            'payment_status' => 'paid',
            'order_status' => 'packing',
        ]);

        $this->assertEquals('SJ-20261113-9999', $transaction->delivery_order_number);

        $response = $this->get("/warehouse/orders/{$transaction->id}/delivery-order");
        $response->assertStatus(200);
        $response->assertSee('SURAT JALAN');
        $response->assertSee('SJ-20261113-9999');
        $response->assertSee('PT Maju Bersama');
        $response->assertSee('Bagian Gudang');
        $response->assertSee('Kurir Pengantar');
        $response->assertSee('Penerima Barang');
    }

    public function test_warehouse_order_status_update_from_pending_to_packing_without_notes(): void
    {
        $this->actingAs($this->gudang);

        $transaction = Transaction::create([
            'invoice_number' => 'INV-20261113-7777',
            'user_id' => $this->kasir->id,
            'customer_name' => 'Bapak Rudi',
            'shipping_method_id' => $this->shippingMethod->id,
            'subtotal' => 50000,
            'grand_total' => 50000,
            'paid_amount' => 50000,
            'payment_method' => 'cash',
            'payment_status' => 'paid',
            'order_status' => 'pending',
        ]);

        $response = $this->post("/warehouse/orders/{$transaction->id}/status", [
            'order_status' => 'packing',
        ]);

        $response->assertRedirect();
        $transaction->refresh();
        $this->assertEquals('packing', $transaction->order_status);

        $this->assertDatabaseHas('order_trackings', [
            'transaction_id' => $transaction->id,
            'status_title' => 'Sedang Dikemas di Gudang',
        ]);
    }

    public function test_warehouse_opname_adjustment_records_stock_movement(): void
    {
        $this->actingAs($this->gudang);

        $response = $this->post('/warehouse/opname', [
            'product_id' => $this->product->id,
            'physical_stock' => 60,
            'notes' => 'Audit stok opname bulanan rak A-01',
        ]);

        $response->assertRedirect('/warehouse/opname');
        $this->product->refresh();
        $this->assertEquals(60, $this->product->stock);

        $this->assertDatabaseHas('stock_movements', [
            'product_id' => $this->product->id,
            'type' => 'opname',
            'stock_before' => 50,
            'stock_after' => 60,
            'qty_change' => 10,
            'notes' => 'Audit stok opname bulanan rak A-01',
        ]);
    }

    public function test_courier_can_update_live_location(): void
    {
        $transaction = Transaction::create([
            'invoice_number' => 'INV-20261113-8888',
            'user_id' => $this->kasir->id,
            'courier_id' => $this->kurir->id,
            'customer_name' => 'Bapak Joko',
            'shipping_method_id' => $this->shippingMethod->id,
            'subtotal' => 70000,
            'grand_total' => 70000,
            'paid_amount' => 70000,
            'payment_method' => 'cash',
            'payment_status' => 'paid',
            'order_status' => 'shipped',
        ]);

        $this->actingAs($this->kurir);

        $response = $this->postJson('/courier/update-location', [
            'transaction_id' => $transaction->id,
            'latitude' => -6.208763,
            'longitude' => 106.845599,
            'status_note' => 'Kurir melewati jalan protokol',
        ]);

        $response->assertStatus(200);
        $response->assertJson(['success' => true]);

        $transaction->refresh();
        $this->assertEquals(-6.208763, (float) $transaction->current_lat);
        $this->assertEquals(106.845599, (float) $transaction->current_lng);

        $this->assertDatabaseHas('order_trackings', [
            'transaction_id' => $transaction->id,
            'status_title' => 'Kurir Dalam Perjalanan',
            'latitude' => -6.208763,
            'longitude' => 106.845599,
        ]);
    }

    public function test_admin_can_void_transaction_and_restore_stock(): void
    {
        $this->actingAs($this->kasir);

        // Make purchase of 2 units
        $this->postJson('/pos/checkout', [
            'customer_name' => 'Pelanggan Void Test',
            'shipping_method_id' => $this->shippingMethod->id,
            'payment_method' => 'cash',
            'payment_status' => 'paid',
            'items' => [
                [
                    'product_id' => $this->product->id,
                    'qty' => 2,
                ],
            ],
        ]);

        $this->product->refresh();
        $this->assertEquals(48, $this->product->stock);

        $transaction = Transaction::latest('id')->first();

        // Admin voids the transaction
        $this->actingAs($this->admin);

        $response = $this->post("/transactions/{$transaction->id}/void", [
            'void_reason' => 'Permintaan pembatalan kasir',
        ]);

        $response->assertRedirect();

        // Product stock should be restored to 50
        $this->product->refresh();
        $this->assertEquals(50, $this->product->stock);

        // Transaction status should be void & cancelled
        $transaction->refresh();
        $this->assertEquals('void', $transaction->payment_status);
        $this->assertEquals('cancelled', $transaction->order_status);

        // Check stock movement restored
        $this->assertDatabaseHas('stock_movements', [
            'product_id' => $this->product->id,
            'type' => 'in',
            'qty_change' => 2,
            'reference_code' => 'VOID-'.$transaction->invoice_number,
        ]);
    }

    public function test_native_csv_export_returns_stream_with_bom(): void
    {
        $this->actingAs($this->admin);

        $response = $this->get('/reports/export-csv');
        $response->assertStatus(200);
        $response->assertHeader('Content-Type', 'text/csv; charset=UTF-8');
        $this->assertStringContainsString('Laporan_Penjualan_NiagaTrack_', $response->headers->get('Content-Disposition'));
    }

    public function test_registration_screen_can_be_rendered(): void
    {
        $response = $this->get('/register');

        $response->assertStatus(200);
        $response->assertSee('Daftar Akun Baru');
        $response->assertSee('Pilih Peran Operasional');
    }

    public function test_new_user_can_register_as_kasir_and_redirects_to_pos(): void
    {
        $response = $this->post('/register', [
            'name' => 'Staf Kasir Baru',
            'username' => 'kasirbaru_test',
            'email' => 'kasirbaru_test@niagatrack.local',
            'role' => 'kasir',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
        ]);

        $response->assertRedirect(route('pos.index'));
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'username' => 'kasirbaru_test',
            'email' => 'kasirbaru_test@niagatrack.local',
            'role' => 'kasir',
            'is_active' => true,
        ]);
    }

    public function test_new_user_can_register_as_kurir_and_redirects_to_courier(): void
    {
        $response = $this->post('/register', [
            'name' => 'Kurir Lapangan Baru',
            'username' => 'kurirbaru_test',
            'email' => 'kurirbaru_test@niagatrack.local',
            'role' => 'kurir',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
        ]);

        $response->assertRedirect(route('courier.index'));
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'username' => 'kurirbaru_test',
            'role' => 'kurir',
        ]);
    }

    public function test_registration_fails_when_data_is_invalid(): void
    {
        $response = $this->post('/register', [
            'name' => '',
            'username' => 'admin_test', // already exists in setup
            'email' => 'not-an-email',
            'role' => 'superadmin', // invalid role
            'password' => '123',
            'password_confirmation' => 'mismatch',
        ]);

        $response->assertSessionHasErrors(['name', 'username', 'email', 'role', 'password']);
    }

    public function test_user_can_view_profile_page(): void
    {
        $this->actingAs($this->kasir);

        $response = $this->get('/profile');
        $response->assertStatus(200);
        $response->assertSee('Informasi Dasar Profil');
        $response->assertSee($this->kasir->name);
    }

    public function test_user_can_update_profile_info_with_same_username_and_email(): void
    {
        $this->actingAs($this->kasir);

        $response = $this->put('/profile', [
            'name' => 'Nama Kasir Diperbarui',
            'username' => $this->kasir->username, // Keeping same username shouldn't fail unique validation
            'email' => $this->kasir->email,       // Keeping same email shouldn't fail unique validation
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('users', [
            'id' => $this->kasir->id,
            'name' => 'Nama Kasir Diperbarui',
            'username' => $this->kasir->username,
        ]);
    }

    public function test_user_cannot_take_another_users_username(): void
    {
        $this->actingAs($this->kasir);

        $response = $this->put('/profile', [
            'name' => 'Coba Ambil Username Admin',
            'username' => $this->admin->username, // already belongs to admin
            'email' => $this->kasir->email,
        ]);

        $response->assertSessionHasErrors(['username']);
    }

    public function test_user_can_update_password_with_valid_current_password(): void
    {
        $user = User::factory()->create([
            'username' => 'pwd_test_user',
            'email' => 'pwd_test@niagatrack.local',
            'password' => bcrypt('oldpassword123'),
            'role' => 'kasir',
            'is_active' => true,
        ]);

        $this->actingAs($user);

        $response = $this->put('/profile/password', [
            'current_password' => 'oldpassword123',
            'password' => 'newpassword456',
            'password_confirmation' => 'newpassword456',
        ]);

        $response->assertRedirect();
        $user->refresh();
        $this->assertTrue(Hash::check('newpassword456', $user->password));
    }

    public function test_user_cannot_update_password_with_incorrect_current_password(): void
    {
        $user = User::factory()->create([
            'username' => 'pwd_fail_user',
            'email' => 'pwd_fail@niagatrack.local',
            'password' => bcrypt('correctpwd123'),
            'role' => 'gudang',
            'is_active' => true,
        ]);

        $this->actingAs($user);

        $response = $this->put('/profile/password', [
            'current_password' => 'wrongpassword',
            'password' => 'newpassword456',
            'password_confirmation' => 'newpassword456',
        ]);

        $response->assertSessionHasErrors(['current_password']);
    }

    public function test_multiple_users_with_same_role_can_coexist_independently(): void
    {
        $kasir1 = User::factory()->create([
            'name' => 'Kasir Toko Shift 1',
            'username' => 'kasir_shift1',
            'email' => 'shift1@niagatrack.local',
            'role' => 'kasir',
            'is_active' => true,
        ]);

        $kasir2 = User::factory()->create([
            'name' => 'Kasir Toko Shift 2',
            'username' => 'kasir_shift2',
            'email' => 'shift2@niagatrack.local',
            'role' => 'kasir',
            'is_active' => true,
        ]);

        // Both belong to same role
        $this->assertEquals($kasir1->role, $kasir2->role);
        $this->assertNotEquals($kasir1->id, $kasir2->id);

        // Kasir 1 updates their profile
        $this->actingAs($kasir1);
        $response1 = $this->put('/profile', [
            'name' => 'Kasir Shift 1 Updated',
            'username' => 'kasir_shift1',
            'email' => 'shift1_updated@niagatrack.local',
        ]);
        $response1->assertRedirect();

        // Kasir 2 profile remains intact
        $kasir2->refresh();
        $this->assertEquals('Kasir Toko Shift 2', $kasir2->name);

        // Kasir 2 can update their own profile independently
        $this->actingAs($kasir2);
        $response2 = $this->put('/profile', [
            'name' => 'Kasir Shift 2 Updated',
            'username' => 'kasir_shift2',
            'email' => 'shift2@niagatrack.local',
        ]);
        $response2->assertRedirect();

        $kasir1->refresh();
        $this->assertEquals('Kasir Shift 1 Updated', $kasir1->name);
    }
}
