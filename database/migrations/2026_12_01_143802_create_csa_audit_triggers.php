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

        // 1. Trigger AFTER UPDATE pada tabel products (Stok & Harga)
        DB::unprepared("
            CREATE TRIGGER trg_products_after_update
            AFTER UPDATE ON products
            FOR EACH ROW
            BEGIN
                IF NOT (OLD.sku <=> NEW.sku)
                   OR NOT (OLD.name <=> NEW.name)
                   OR NOT (OLD.retail_price <=> NEW.retail_price)
                   OR NOT (OLD.wholesale_price <=> NEW.wholesale_price)
                   OR NOT (OLD.wholesale_min_qty <=> NEW.wholesale_min_qty)
                   OR NOT (OLD.stock <=> NEW.stock)
                   OR NOT (OLD.min_stock_alert <=> NEW.min_stock_alert) THEN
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
                        'UPDATE',
                        NEW.id,
                        JSON_OBJECT(
                            'sku', OLD.sku,
                            'name', OLD.name,
                            'retail_price', OLD.retail_price,
                            'wholesale_price', OLD.wholesale_price,
                            'wholesale_min_qty', OLD.wholesale_min_qty,
                            'stock', OLD.stock,
                            'min_stock_alert', OLD.min_stock_alert
                        ),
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
                END IF;
            END
        ");

        // 2. Trigger AFTER DELETE pada tabel products
        DB::unprepared("
            CREATE TRIGGER trg_products_after_delete
            AFTER DELETE ON products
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
                    'DELETE',
                    OLD.id,
                    JSON_OBJECT(
                        'sku', OLD.sku,
                        'name', OLD.name,
                        'retail_price', OLD.retail_price,
                        'wholesale_price', OLD.wholesale_price,
                        'wholesale_min_qty', OLD.wholesale_min_qty,
                        'stock', OLD.stock,
                        'min_stock_alert', OLD.min_stock_alert
                    ),
                    NULL,
                    USER(),
                    NOW()
                );
            END
        ");

        // 3. Trigger AFTER UPDATE pada tabel transactions (POS, Pembayaran & Status Surat Jalan)
        DB::unprepared("
            CREATE TRIGGER trg_transactions_after_update
            AFTER UPDATE ON transactions
            FOR EACH ROW
            BEGIN
                IF NOT (OLD.courier_id <=> NEW.courier_id)
                   OR NOT (OLD.shipping_method_id <=> NEW.shipping_method_id)
                   OR NOT (OLD.tracking_number <=> NEW.tracking_number)
                   OR NOT (OLD.grand_total <=> NEW.grand_total)
                   OR NOT (OLD.paid_amount <=> NEW.paid_amount)
                   OR NOT (OLD.payment_status <=> NEW.payment_status)
                   OR NOT (OLD.order_status <=> NEW.order_status)
                   OR NOT (OLD.shipping_address <=> NEW.shipping_address) THEN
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
                        'UPDATE',
                        NEW.id,
                        JSON_OBJECT(
                            'invoice_number', OLD.invoice_number,
                            'courier_id', OLD.courier_id,
                            'shipping_method_id', OLD.shipping_method_id,
                            'tracking_number', OLD.tracking_number,
                            'grand_total', OLD.grand_total,
                            'paid_amount', OLD.paid_amount,
                            'payment_status', OLD.payment_status,
                            'order_status', OLD.order_status,
                            'shipping_address', OLD.shipping_address
                        ),
                        JSON_OBJECT(
                            'invoice_number', NEW.invoice_number,
                            'courier_id', NEW.courier_id,
                            'shipping_method_id', NEW.shipping_method_id,
                            'tracking_number', NEW.tracking_number,
                            'grand_total', NEW.grand_total,
                            'paid_amount', NEW.paid_amount,
                            'payment_status', NEW.payment_status,
                            'order_status', NEW.order_status,
                            'shipping_address', NEW.shipping_address
                        ),
                        USER(),
                        NOW()
                    );
                END IF;
            END
        ");

        // 4. Trigger AFTER DELETE pada tabel transactions
        DB::unprepared("
            CREATE TRIGGER trg_transactions_after_delete
            AFTER DELETE ON transactions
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
                    'DELETE',
                    OLD.id,
                    JSON_OBJECT(
                        'invoice_number', OLD.invoice_number,
                        'courier_id', OLD.courier_id,
                        'shipping_method_id', OLD.shipping_method_id,
                        'tracking_number', OLD.tracking_number,
                        'grand_total', OLD.grand_total,
                        'paid_amount', OLD.paid_amount,
                        'payment_status', OLD.payment_status,
                        'order_status', OLD.order_status,
                        'shipping_address', OLD.shipping_address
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
        DB::unprepared('DROP TRIGGER IF EXISTS trg_products_after_update');
        DB::unprepared('DROP TRIGGER IF EXISTS trg_products_after_delete');
        DB::unprepared('DROP TRIGGER IF EXISTS trg_transactions_after_update');
        DB::unprepared('DROP TRIGGER IF EXISTS trg_transactions_after_delete');
    }
};
