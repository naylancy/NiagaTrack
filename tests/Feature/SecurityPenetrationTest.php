<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\OrderTracking;
use App\Models\Product;
use App\Models\ShippingMethod;
use App\Models\SystemErrorLog;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SecurityPenetrationTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected User $kasir;

    protected User $gudang;

    protected User $kurir1;

    protected User $kurir2;

    protected Category $category;

    protected Product $product;

    protected ShippingMethod $shippingMethod;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create([
            'username' => 'pt_admin',
            'email' => 'pt_admin@niagatrack.local',
            'role' => 'admin',
            'is_active' => true,
        ]);

        $this->kasir = User::factory()->create([
            'username' => 'pt_kasir',
            'email' => 'pt_kasir@niagatrack.local',
            'role' => 'kasir',
            'is_active' => true,
        ]);

        $this->gudang = User::factory()->create([
            'username' => 'pt_gudang',
            'email' => 'pt_gudang@niagatrack.local',
            'role' => 'gudang',
            'is_active' => true,
        ]);

        $this->kurir1 = User::factory()->create([
            'username' => 'pt_kurir1',
            'email' => 'pt_kurir1@niagatrack.local',
            'role' => 'kurir',
            'is_active' => true,
        ]);

        $this->kurir2 = User::factory()->create([
            'username' => 'pt_kurir2',
            'email' => 'pt_kurir2@niagatrack.local',
            'role' => 'kurir',
            'is_active' => true,
        ]);

        $this->category = Category::create([
            'name' => 'PT Test Category',
            'description' => 'Category for security verification',
        ]);

        $this->product = Product::create([
            'category_id' => $this->category->id,
            'sku' => 'PT-SKU-001',
            'name' => 'Produk Uji Keamanan',
            'unit' => 'pcs',
            'retail_price' => 50000,
            'wholesale_price' => 45000,
            'wholesale_min_qty' => 5,
            'stock' => 25,
            'min_stock_alert' => 5,
        ]);

        $this->shippingMethod = ShippingMethod::create([
            'name' => 'Kurir Internal NiagaTrack',
            'is_active' => true,
        ]);
    }

    public function test_unauthenticated_users_are_redirected_from_protected_routes(): void
    {
        foreach (['/dashboard', '/pos', '/warehouse', '/courier/tasks', '/users', '/reports', '/csa-monitor'] as $route) {
            $this->get($route)->assertRedirect(route('login'));
        }
    }

    public function test_vertical_privilege_escalation_is_blocked_across_roles(): void
    {
        $transaction = $this->createSampleTransaction();

        // Kasir cannot access Admin-only endpoints or Warehouse
        $this->actingAs($this->kasir);
        $this->get('/users')->assertStatus(403);
        $this->get('/reports')->assertStatus(403);
        $this->get('/reports/export-csv')->assertStatus(403);
        $this->get('/products/create')->assertStatus(403);
        $this->get('/csa-monitor')->assertStatus(403);
        $this->get('/warehouse')->assertStatus(403);
        $this->post("/transactions/{$transaction->id}/void", ['void_reason' => 'Test'])->assertStatus(403);

        // Gudang cannot access POS, Users, Reports, CSA Monitor, or Void
        $this->actingAs($this->gudang);
        $this->get('/pos')->assertStatus(403);
        $this->get('/users')->assertStatus(403);
        $this->get('/csa-monitor')->assertStatus(403);
        $this->post("/transactions/{$transaction->id}/void", ['void_reason' => 'Test'])->assertStatus(403);

        // Kurir cannot access POS, Warehouse, Delivery Order, or CSA Monitor
        $this->actingAs($this->kurir1);
        $this->get('/pos')->assertStatus(403);
        $this->get('/warehouse')->assertStatus(403);
        $this->get("/warehouse/orders/{$transaction->id}/delivery-order")->assertStatus(403);
        $this->get('/csa-monitor')->assertStatus(403);
    }

    public function test_horizontal_idor_courier_cannot_modify_another_couriers_order(): void
    {
        $transaction = $this->createSampleTransaction([
            'courier_id' => $this->kurir1->id,
            'order_status' => 'shipped',
        ]);

        // Kurir 2 attempts to update GPS location, checkpoint, or complete Kurir 1's delivery
        $this->actingAs($this->kurir2);

        $this->postJson('/courier/update-location', [
            'transaction_id' => $transaction->id,
            'latitude' => -6.200000,
            'longitude' => 106.816666,
        ])->assertStatus(403);

        $this->postJson('/courier/add-checkpoint', [
            'transaction_id' => $transaction->id,
            'status_title' => 'Unauthorized Checkpoint',
            'description' => 'Attempted IDOR',
        ])->assertStatus(403);

        $this->post("/courier/orders/{$transaction->id}/complete", [
            'receiver_note' => 'Attempted IDOR complete',
        ])->assertStatus(403);
    }

    public function test_public_registration_blocks_admin_role_escalation(): void
    {
        $response = $this->post('/register', [
            'name' => 'Unauthorized Admin',
            'username' => 'fake_admin',
            'email' => 'fake_admin@niagatrack.local',
            'role' => 'admin',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertSessionHasErrors(['role']);
        $this->assertDatabaseMissing('users', ['username' => 'fake_admin']);
    }

    public function test_inactive_user_cannot_login_and_admin_cannot_self_deactivate(): void
    {
        $inactive = User::factory()->create([
            'username' => 'inactive_staff',
            'email' => 'inactive@niagatrack.local',
            'password' => bcrypt('password123'),
            'role' => 'kasir',
            'is_active' => false,
        ]);

        $loginResp = $this->post('/login', [
            'login' => 'inactive_staff',
            'password' => 'password123',
        ]);

        $loginResp->assertSessionHasErrors(['login']);
        $this->assertGuest();

        // Admin cannot toggle/deactivate themselves
        $this->actingAs($this->admin);
        $this->post("/users/{$this->admin->id}/toggle")->assertSessionHasErrors(['error']);
        $this->admin->refresh();
        $this->assertTrue($this->admin->is_active);
    }

    public function test_pos_rejects_excessive_discount_and_ignores_client_price_tampering(): void
    {
        $this->actingAs($this->kasir);

        // Attempt discount larger than subtotal (1 * 50000 = 50000, discount = 999999)
        $badDiscount = $this->postJson('/pos/checkout', [
            'customer_name' => 'Test Buyer',
            'shipping_method_id' => $this->shippingMethod->id,
            'shipping_cost' => 0,
            'discount' => 999999,
            'payment_method' => 'cash',
            'payment_status' => 'paid',
            'items' => [
                ['product_id' => $this->product->id, 'qty' => 1, 'unit_price' => 1],
            ],
        ]);
        $badDiscount->assertStatus(422);

        // Attempt supplying fake unit_price=1; server must charge DB retail_price=50000
        $validCheckout = $this->postJson('/pos/checkout', [
            'customer_name' => 'Integrity Buyer',
            'shipping_method_id' => $this->shippingMethod->id,
            'shipping_cost' => 0,
            'discount' => 0,
            'payment_method' => 'cash',
            'payment_status' => 'paid',
            'items' => [
                ['product_id' => $this->product->id, 'qty' => 1, 'unit_price' => 1],
            ],
        ]);
        $validCheckout->assertStatus(200);

        $this->assertDatabaseHas('transactions', [
            'customer_name' => 'Integrity Buyer',
            'subtotal' => 50000,
            'grand_total' => 50000,
        ]);
    }

    public function test_payment_and_warehouse_reject_invalid_state_and_non_courier_assignment(): void
    {
        $voidTrx = $this->createSampleTransaction([
            'payment_status' => 'void',
            'order_status' => 'cancelled',
        ]);

        $this->actingAs($this->kasir);
        $this->post("/transactions/{$voidTrx->id}/payment", [
            'payment_method' => 'cash',
            'additional_amount' => 10000,
        ])->assertSessionHasErrors(['error']);

        // Warehouse cannot process void/cancelled orders or assign non-courier user
        $packingTrx = $this->createSampleTransaction(['order_status' => 'packing']);

        $this->actingAs($this->gudang);
        $this->post("/warehouse/orders/{$voidTrx->id}/status", [
            'order_status' => 'packing',
        ])->assertSessionHasErrors(['error']);

        $this->post("/warehouse/orders/{$packingTrx->id}/status", [
            'order_status' => 'shipped',
            'courier_id' => $this->admin->id, // Not a kurir
        ])->assertSessionHasErrors(['courier_id']);
    }

    public function test_sql_injection_strings_and_xss_payloads_are_safely_handled(): void
    {
        $this->actingAs($this->admin);

        // Parameterized search resists SQL meta-characters without crashing or returning all rows inappropriately
        $sqliSearch = $this->getJson('/api/products/search?q='.urlencode("' OR 1=1 --"));
        $sqliSearch->assertStatus(200);
        $sqliSearch->assertExactJson([]);

        // XSS tag in OrderTracking description must be hex-encoded inside inline script on public tracking
        $trx = $this->createSampleTransaction(['invoice_number' => 'INV-20261207-XSS1']);
        OrderTracking::create([
            'transaction_id' => $trx->id,
            'user_id' => $this->admin->id,
            'status_title' => 'Status <script>alert(1)</script>',
            'description' => 'Notes </script><script>alert("xss")</script>',
        ]);

        $trackPage = $this->get('/track-order?invoice=INV-20261207-XSS1');
        $trackPage->assertStatus(200);
        $trackPage->assertDontSee('</script><script>alert("xss")</script>', false);
    }

    public function test_csv_export_sanitizes_spreadsheet_formula_prefixes(): void
    {
        $this->createSampleTransaction([
            'invoice_number' => 'INV-20261207-CSV1',
            'customer_name' => '=CMD("calc")',
            'notes' => '+1+1',
        ]);

        $this->actingAs($this->admin);
        $response = $this->get('/reports/export-csv');
        $response->assertStatus(200);

        $csvContent = $response->streamedContent();
        $this->assertStringContainsString("'=CMD(", $csvContent);
        $this->assertStringContainsString("'+1+1", $csvContent);
    }

    public function test_login_rate_limiter_returns_429_and_logs_security_warning(): void
    {
        for ($i = 0; $i < 10; $i++) {
            $this->post('/login', [
                'login' => 'nonexistent_user',
                'password' => 'wrong_pass',
            ]);
        }

        $throttled = $this->post('/login', [
            'login' => 'nonexistent_user',
            'password' => 'wrong_pass',
        ]);

        $throttled->assertStatus(429);

        $warning = SystemErrorLog::where('severity', 'WARNING')
            ->where('message', 'like', '%429%')
            ->latest('id')
            ->first();

        $this->assertNotNull($warning);
    }

    /**
     * @param  array<string, mixed>  $overrides
     */
    private function createSampleTransaction(array $overrides = []): Transaction
    {
        return Transaction::create(array_merge([
            'invoice_number' => 'INV-20261207-'.str_pad((string) random_int(1, 9999), 4, '0', STR_PAD_LEFT),
            'user_id' => $this->kasir->id,
            'courier_id' => $this->kurir1->id,
            'customer_name' => 'Pelanggan Uji',
            'shipping_method_id' => $this->shippingMethod->id,
            'shipping_cost' => 10000,
            'subtotal' => 50000,
            'discount' => 0,
            'grand_total' => 60000,
            'paid_amount' => 30000,
            'payment_method' => 'cash',
            'payment_status' => 'dp',
            'order_status' => 'packing',
        ], $overrides));
    }
}
