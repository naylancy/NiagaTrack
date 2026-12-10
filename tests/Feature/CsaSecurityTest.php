<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\DbAuditLog;
use App\Models\Product;
use App\Models\ShippingMethod;
use App\Models\SystemErrorLog;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use RuntimeException;
use Tests\TestCase;

class CsaSecurityTest extends TestCase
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

        $this->admin = User::factory()->create([
            'username' => 'csa_admin',
            'email' => 'csa_admin@niagatrack.local',
            'role' => 'admin',
            'is_active' => true,
        ]);

        $this->kasir = User::factory()->create([
            'username' => 'csa_kasir',
            'email' => 'csa_kasir@niagatrack.local',
            'role' => 'kasir',
            'is_active' => true,
        ]);

        $this->gudang = User::factory()->create([
            'username' => 'csa_gudang',
            'email' => 'csa_gudang@niagatrack.local',
            'role' => 'gudang',
            'is_active' => true,
        ]);

        $this->kurir = User::factory()->create([
            'username' => 'csa_kurir',
            'email' => 'csa_kurir@niagatrack.local',
            'role' => 'kurir',
            'is_active' => true,
        ]);

        $this->category = Category::create([
            'name' => 'CSA Test Category',
            'description' => 'Category for CSA audit tests',
        ]);

        $this->product = Product::create([
            'category_id' => $this->category->id,
            'sku' => 'CSA-PROD-001',
            'name' => 'Produk Uji CSA',
            'unit' => 'pcs',
            'retail_price' => 25000,
            'wholesale_price' => 20000,
            'wholesale_min_qty' => 5,
            'stock' => 100,
            'min_stock_alert' => 10,
        ]);

        $this->shippingMethod = ShippingMethod::create([
            'name' => 'Kurir Internal NiagaTrack',
            'is_active' => true,
        ]);
    }

    public function test_admin_can_access_csa_monitor_with_all_four_tabs(): void
    {
        $this->actingAs($this->admin);

        $response = $this->get('/csa-monitor');

        $response->assertStatus(200);
        $response->assertSee('CSA Security');
        $response->assertSee('1. Error Log');
        $response->assertSee('2. Database Audit Log (Trigger)');
        $response->assertSee('3. Scenario');
        $response->assertSee('4. System Documentation');
        $response->assertSee('NT-01');
        $response->assertSee('NT-06');
    }

    public function test_non_admin_is_blocked_from_csa_monitor_and_logged_as_403_warning(): void
    {
        $this->actingAs($this->kurir);

        $response = $this->get('/csa-monitor');
        $response->assertStatus(403);

        $this->assertDatabaseHas('system_error_logs', [
            'user_id' => $this->kurir->id,
            'severity' => 'WARNING',
            'method' => 'GET',
        ]);

        $log = SystemErrorLog::where('user_id', $this->kurir->id)->latest('id')->first();
        $this->assertNotNull($log);
        $this->assertStringContainsString('403 Forbidden', $log->message);
    }

    public function test_mysql_triggers_log_product_update_and_delete_to_db_audit_logs(): void
    {
        // Trigger AFTER UPDATE on products
        $this->product->update([
            'stock' => 75,
            'retail_price' => 27500,
        ]);

        $updateAudit = DbAuditLog::where('table_name', 'products')
            ->where('action_type', 'UPDATE')
            ->where('record_id', $this->product->id)
            ->latest('id')
            ->first();

        $this->assertNotNull($updateAudit);
        $this->assertEquals(100, $updateAudit->old_values['stock']);
        $this->assertEquals(75, $updateAudit->new_values['stock']);
        $this->assertEquals(25000, (float) $updateAudit->old_values['retail_price']);
        $this->assertEquals(27500, (float) $updateAudit->new_values['retail_price']);
        $this->assertNotEmpty($updateAudit->db_user);

        // Trigger AFTER DELETE on products
        $deletedId = $this->product->id;
        $this->product->delete();

        $deleteAudit = DbAuditLog::where('table_name', 'products')
            ->where('action_type', 'DELETE')
            ->where('record_id', $deletedId)
            ->latest('id')
            ->first();

        $this->assertNotNull($deleteAudit);
        $this->assertEquals('CSA-PROD-001', $deleteAudit->old_values['sku']);
        $this->assertNull($deleteAudit->new_values);
    }

    public function test_mysql_triggers_log_transaction_status_and_courier_changes(): void
    {
        $transaction = Transaction::create([
            'invoice_number' => 'INV-20261201-0001',
            'user_id' => $this->kasir->id,
            'customer_name' => 'Toko Uji Audit',
            'shipping_method_id' => $this->shippingMethod->id,
            'shipping_cost' => 10000,
            'subtotal' => 100000,
            'discount' => 0,
            'grand_total' => 110000,
            'paid_amount' => 110000,
            'payment_method' => 'cash',
            'payment_status' => 'paid',
            'order_status' => 'pending',
        ]);

        $transaction->update([
            'order_status' => 'shipped',
            'courier_id' => $this->kurir->id,
            'tracking_number' => 'NT-CSA-999',
        ]);

        $trxAudit = DbAuditLog::where('table_name', 'transactions')
            ->where('action_type', 'UPDATE')
            ->where('record_id', $transaction->id)
            ->latest('id')
            ->first();

        $this->assertNotNull($trxAudit);
        $this->assertEquals('pending', $trxAudit->old_values['order_status']);
        $this->assertEquals('shipped', $trxAudit->new_values['order_status']);
        $this->assertEquals($this->kurir->id, $trxAudit->new_values['courier_id']);
        $this->assertEquals('NT-CSA-999', $trxAudit->new_values['tracking_number']);
    }

    public function test_admin_can_trigger_error_reporting_simulation(): void
    {
        $this->actingAs($this->admin);

        $response = $this->post('/csa-monitor/simulate-error', [
            'simulation_type' => 'exception',
        ]);

        $response->assertRedirect('/csa-monitor?tab=errors');
        $this->assertDatabaseHas('system_error_logs', [
            'user_id' => $this->admin->id,
            'severity' => 'ERROR',
        ]);

        $todayAuditFile = storage_path('logs/niagatrack_audit-'.now()->format('Y-m-d').'.log');
        $this->assertFileExists($todayAuditFile);
    }

    public function test_unhandled_exception_is_logged_safely_when_app_debug_is_false(): void
    {
        config(['app.debug' => false]);

        Route::middleware('web')->get('/_csa-test-crash', function () {
            throw new RuntimeException('Simulated unhandled exception for CSA NT-06');
        });

        $this->actingAs($this->admin);
        $response = $this->get('/_csa-test-crash');

        $response->assertStatus(500);
        $response->assertDontSee('Simulated unhandled exception for CSA NT-06');

        $this->assertDatabaseHas('system_error_logs', [
            'user_id' => $this->admin->id,
            'severity' => 'ERROR',
            'message' => 'Simulated unhandled exception for CSA NT-06',
        ]);
    }

    public function test_extended_mysql_triggers_log_inserts_user_role_changes_and_error_log_tampering(): void
    {
        // Product INSERT trigger from setUp() should already exist in db_audit_logs
        $this->assertDatabaseHas('db_audit_logs', [
            'table_name' => 'products',
            'action_type' => 'INSERT',
            'record_id' => $this->product->id,
        ]);

        // User UPDATE (role change) trigger
        $this->kasir->update(['role' => 'gudang']);
        $userAudit = DbAuditLog::where('table_name', 'users')
            ->where('action_type', 'UPDATE')
            ->where('record_id', $this->kasir->id)
            ->latest('id')
            ->first();

        $this->assertNotNull($userAudit);
        $this->assertEquals('kasir', $userAudit->old_values['role']);
        $this->assertEquals('gudang', $userAudit->new_values['role']);

        // Anti-tamper trigger on system_error_logs DELETE
        $errLog = SystemErrorLog::create([
            'user_id' => $this->admin->id,
            'module' => 'GENERAL',
            'severity' => 'INFO',
            'endpoint' => '/test',
            'method' => 'GET',
            'ip_address' => '127.0.0.1',
            'message' => 'Log integrity test entry',
        ]);

        $errId = $errLog->id;
        $errLog->delete();

        $this->assertDatabaseHas('db_audit_logs', [
            'table_name' => 'system_error_logs',
            'action_type' => 'DELETE',
            'record_id' => $errId,
        ]);
    }
}
