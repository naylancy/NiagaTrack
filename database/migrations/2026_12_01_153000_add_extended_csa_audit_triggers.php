<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $this->dropTriggers();

        // 1. Trigger AFTER INSERT pada tabel products
        DB::unprepared("
            CREATE TRIGGER trg_products_after_insert
            AFTER INSERT ON products
            FOR EACH ROW
            BEGIN
                INSERT INTO db_audit_logs (
                    table_name,
                    action_type,
                    record_id,
                    old_values,
                    new_values,
                    db_user,
                    created_at
                ) VALUES (
                    'products',
                    'INSERT',
                    NEW.id,
                    NULL,
                    JSON_OBJECT(
                        'sku', NEW.sku,
                        'name', NEW.name,
                        'retail_price', NEW.retail_price,
                        'wholesale_price', NEW.wholesale_price,
                        'wholesale_min_qty', NEW.wholesale_min_qty,
                        'stock', NEW.stock,
                        'min_stock_alert', NEW.min_stock_alert
                    ),
                    USER(),
                    NOW()
                );
            END
        ");

        // 2. Trigger AFTER INSERT pada tabel transactions (POS & Surat Jalan)
        DB::unprepared("
            CREATE TRIGGER trg_transactions_after_insert
            AFTER INSERT ON transactions
            FOR EACH ROW
            BEGIN
                INSERT INTO db_audit_logs (
                    table_name,
                    action_type,
                    record_id,
                    old_values,
                    new_values,
                    db_user,
                    created_at
                ) VALUES (
                    'transactions',
                    'INSERT',
                    NEW.id,
                    NULL,
                    JSON_OBJECT(
                        'invoice_number', NEW.invoice_number,
                        'user_id', NEW.user_id,
                        'courier_id', NEW.courier_id,
                        'shipping_method_id', NEW.shipping_method_id,
                        'grand_total', NEW.grand_total,
                        'paid_amount', NEW.paid_amount,
                        'payment_status', NEW.payment_status,
                        'order_status', NEW.order_status
                    ),
                    USER(),
                    NOW()
                );
            END
        ");

        // 3. Trigger AFTER INSERT pada tabel stock_movements (Mutasi Stok Gudang)
        DB::unprepared("
            CREATE TRIGGER trg_stock_movements_after_insert
            AFTER INSERT ON stock_movements
            FOR EACH ROW
            BEGIN
                INSERT INTO db_audit_logs (
                    table_name,
                    action_type,
                    record_id,
                    old_values,
                    new_values,
                    db_user,
                    created_at
                ) VALUES (
                    'stock_movements',
                    'INSERT',
                    NEW.id,
                    NULL,
                    JSON_OBJECT(
                        'product_id', NEW.product_id,
                        'user_id', NEW.user_id,
                        'type', NEW.type,
                        'qty_change', NEW.qty_change,
                        'stock_before', NEW.stock_before,
                        'stock_after', NEW.stock_after,
                        'reference_code', NEW.reference_code
                    ),
                    USER(),
                    NOW()
                );
            END
        ");

        // 4. Trigger AFTER INSERT, UPDATE, DELETE pada tabel users (Keamanan Akun & RBAC, tanpa password)
        DB::unprepared("
            CREATE TRIGGER trg_users_after_insert
            AFTER INSERT ON users
            FOR EACH ROW
            BEGIN
                INSERT INTO db_audit_logs (
                    table_name,
                    action_type,
                    record_id,
                    old_values,
                    new_values,
                    db_user,
                    created_at
                ) VALUES (
                    'users',
                    'INSERT',
                    NEW.id,
                    NULL,
                    JSON_OBJECT(
                        'name', NEW.name,
                        'username', NEW.username,
                        'email', NEW.email,
                        'role', NEW.role,
                        'is_active', NEW.is_active
                    ),
                    USER(),
                    NOW()
                );
            END
        ");

        DB::unprepared("
            CREATE TRIGGER trg_users_after_update
            AFTER UPDATE ON users
            FOR EACH ROW
            BEGIN
                IF NOT (OLD.name <=> NEW.name)
                   OR NOT (OLD.username <=> NEW.username)
                   OR NOT (OLD.email <=> NEW.email)
                   OR NOT (OLD.role <=> NEW.role)
                   OR NOT (OLD.is_active <=> NEW.is_active) THEN
                    INSERT INTO db_audit_logs (
                        table_name,
                        action_type,
                        record_id,
                        old_values,
                        new_values,
                        db_user,
                        created_at
                    ) VALUES (
                        'users',
                        'UPDATE',
                        NEW.id,
                        JSON_OBJECT(
                            'name', OLD.name,
                            'username', OLD.username,
                            'email', OLD.email,
                            'role', OLD.role,
                            'is_active', OLD.is_active
                        ),
                        JSON_OBJECT(
                            'name', NEW.name,
                            'username', NEW.username,
                            'email', NEW.email,
                            'role', NEW.role,
                            'is_active', NEW.is_active
                        ),
                        USER(),
                        NOW()
                    );
                END IF;
            END
        ");

        DB::unprepared("
            CREATE TRIGGER trg_users_after_delete
            AFTER DELETE ON users
            FOR EACH ROW
            BEGIN
                INSERT INTO db_audit_logs (
                    table_name,
                    action_type,
                    record_id,
                    old_values,
                    new_values,
                    db_user,
                    created_at
                ) VALUES (
                    'users',
                    'DELETE',
                    OLD.id,
                    JSON_OBJECT(
                        'name', OLD.name,
                        'username', OLD.username,
                        'email', OLD.email,
                        'role', OLD.role,
                        'is_active', OLD.is_active
                    ),
                    NULL,
                    USER(),
                    NOW()
                );
            END
        ");

        // 5. Anti-Tampering Triggers pada system_error_logs (mendeteksi manipulasi/penghapusan log error)
        DB::unprepared("
            CREATE TRIGGER trg_system_error_logs_after_update
            AFTER UPDATE ON system_error_logs
            FOR EACH ROW
            BEGIN
                INSERT INTO db_audit_logs (
                    table_name,
                    action_type,
                    record_id,
                    old_values,
                    new_values,
                    db_user,
                    created_at
                ) VALUES (
                    'system_error_logs',
                    'UPDATE',
                    NEW.id,
                    JSON_OBJECT(
                        'module', OLD.module,
                        'severity', OLD.severity,
                        'endpoint', OLD.endpoint,
                        'message', OLD.message
                    ),
                    JSON_OBJECT(
                        'module', NEW.module,
                        'severity', NEW.severity,
                        'endpoint', NEW.endpoint,
                        'message', NEW.message
                    ),
                    USER(),
                    NOW()
                );
            END
        ");

        DB::unprepared("
            CREATE TRIGGER trg_system_error_logs_after_delete
            AFTER DELETE ON system_error_logs
            FOR EACH ROW
            BEGIN
                INSERT INTO db_audit_logs (
                    table_name,
                    action_type,
                    record_id,
                    old_values,
                    new_values,
                    db_user,
                    created_at
                ) VALUES (
                    'system_error_logs',
                    'DELETE',
                    OLD.id,
                    JSON_OBJECT(
                        'module', OLD.module,
                        'severity', OLD.severity,
                        'endpoint', OLD.endpoint,
                        'message', OLD.message
                    ),
                    NULL,
                    USER(),
                    NOW()
                );
            END
        ");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $this->dropTriggers();
    }

    private function dropTriggers(): void
    {
        DB::unprepared('DROP TRIGGER IF EXISTS trg_products_after_insert');
        DB::unprepared('DROP TRIGGER IF EXISTS trg_transactions_after_insert');
        DB::unprepared('DROP TRIGGER IF EXISTS trg_stock_movements_after_insert');
        DB::unprepared('DROP TRIGGER IF EXISTS trg_users_after_insert');
        DB::unprepared('DROP TRIGGER IF EXISTS trg_users_after_update');
        DB::unprepared('DROP TRIGGER IF EXISTS trg_users_after_delete');
        DB::unprepared('DROP TRIGGER IF EXISTS trg_system_error_logs_after_update');
        DB::unprepared('DROP TRIGGER IF EXISTS trg_system_error_logs_after_delete');
    }
};
