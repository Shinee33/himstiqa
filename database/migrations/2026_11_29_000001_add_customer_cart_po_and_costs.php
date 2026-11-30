<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Per-user persistent cart
        Schema::create('cart_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->unsignedInteger('quantity')->default(1);
            $table->timestamps();

            $table->unique(['user_id', 'product_id']);
        });

        // Pre-order fields on products
        Schema::table('products', function (Blueprint $table) {
            $table->boolean('is_preorder')->default(false)->after('is_active');
            $table->string('preorder_note')->nullable()->after('is_preorder');
            $table->date('preorder_deadline')->nullable()->after('preorder_note');
            $table->string('estimated_delivery')->nullable()->after('preorder_deadline');
        });

        // Product cost/margin calculator data
        Schema::create('product_costs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->nullable()->constrained()->nullOnDelete();
            $table->string('label');               // Description / name of this calculation
            $table->json('cost_items');            // [{name, amount}]
            $table->decimal('margin_percent', 8, 2)->default(30.00);
            $table->unsignedBigInteger('base_cost');     // Auto-sum of cost_items
            $table->unsignedBigInteger('suggested_price'); // base_cost / (1 - margin/100) rounded
            $table->timestamps();
        });

        // Link orders to logged-in users
        Schema::table('orders', function (Blueprint $table) {
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete()->after('id');
            $table->boolean('is_preorder')->default(false)->after('payment_method');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->dropColumn(['user_id', 'is_preorder']);
        });

        Schema::dropIfExists('product_costs');

        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['is_preorder', 'preorder_note', 'preorder_deadline', 'estimated_delivery']);
        });

        Schema::dropIfExists('cart_items');
    }
};
