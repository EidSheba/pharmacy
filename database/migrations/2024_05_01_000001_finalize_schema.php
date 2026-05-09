<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Fix orders status enum to include 'confirmed'
        if (Schema::hasTable('orders')) {
            DB::statement("ALTER TABLE orders MODIFY COLUMN status ENUM('pending','confirmed','processing','shipped','delivered','cancelled') DEFAULT 'pending'");

            if (!Schema::hasColumn('orders', 'payment_method')) {
                Schema::table('orders', function (Blueprint $table) {
                    $table->string('payment_method')->nullable()->after('notes');
                    $table->string('payment_status')->default('pending')->after('payment_method');
                });
            }
            if (!Schema::hasColumn('orders', 'customer_name')) {
                Schema::table('orders', function (Blueprint $table) {
                    $table->string('customer_name')->nullable();
                    $table->string('customer_email')->nullable();
                });
            }
        }

        // Make order_number nullable
        DB::statement("ALTER TABLE orders MODIFY COLUMN order_number VARCHAR(255) NULL");
        DB::statement("ALTER TABLE orders MODIFY COLUMN customer_name VARCHAR(255) NULL");
        DB::statement("ALTER TABLE orders MODIFY COLUMN customer_email VARCHAR(255) NULL");

        // Fix order_items: add quantity column (was 'qty') and fix qty
        if (Schema::hasTable('order_items')) {
            if (!Schema::hasColumn('order_items', 'quantity')) {
                Schema::table('order_items', function (Blueprint $table) {
                    $table->integer('quantity')->default(1)->after('product_id');
                });
            }
            // Make qty nullable with default
            DB::statement("ALTER TABLE order_items MODIFY COLUMN qty INT NOT NULL DEFAULT 1");
        }
        // Make product_name nullable
        if (Schema::hasTable('order_items')) {
            DB::statement("ALTER TABLE order_items MODIFY COLUMN product_name VARCHAR(255) NULL DEFAULT NULL");
        }
    }

    public function down(): void {}
};
