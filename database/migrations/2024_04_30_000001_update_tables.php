<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Update cart items
        if (Schema::hasTable('cart_items') && !Schema::hasColumn('cart_items', 'quantity')) {
            Schema::table('cart_items', function (Blueprint $table) {
                if (Schema::hasColumn('cart_items', 'qty')) {
                    $table->dropColumn('qty');
                }
                $table->integer('quantity')->default(1)->after('product_id');
            });
        }

        // Update orders
        if (Schema::hasTable('orders')) {
            Schema::table('orders', function (Blueprint $table) {
                // Add missing columns
                if (!Schema::hasColumn('orders', 'phone')) {
                    $table->string('phone')->nullable();
                }
                if (!Schema::hasColumn('orders', 'address')) {
                    $table->text('address')->nullable();
                }
                if (!Schema::hasColumn('orders', 'city')) {
                    $table->string('city')->nullable();
                }
                if (!Schema::hasColumn('orders', 'postal_code')) {
                    $table->string('postal_code')->nullable();
                }
            });
        }

        // Update users
        if (Schema::hasTable('users')) {
            Schema::table('users', function (Blueprint $table) {
                if (!Schema::hasColumn('users', 'role')) {
                    $table->string('role')->default('customer')->after('email');
                }
            });
        }
    }

    public function down(): void
    {
        Schema::table('cart_items', function (Blueprint $table) {
            if (Schema::hasColumn('cart_items', 'quantity')) {
                $table->dropColumn('quantity');
            }
        });

        Schema::table('orders', function (Blueprint $table) {
            if (Schema::hasColumn('orders', 'phone')) {
                $table->dropColumn('phone');
            }
            if (Schema::hasColumn('orders', 'address')) {
                $table->dropColumn('address');
            }
            if (Schema::hasColumn('orders', 'city')) {
                $table->dropColumn('city');
            }
            if (Schema::hasColumn('orders', 'postal_code')) {
                $table->dropColumn('postal_code');
            }
        });
    }
};
