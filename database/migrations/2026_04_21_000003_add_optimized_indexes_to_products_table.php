<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table): void {
            $table->index('price', 'products_price_idx');
            $table->index('rating', 'products_rating_idx');
            $table->index('in_stock', 'products_in_stock_idx');
            $table->index(['category_id', 'in_stock'], 'products_category_in_stock_idx');
            $table->index(['category_id', 'created_at'], 'products_category_created_at_idx');
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table): void {
            $table->dropIndex('products_category_created_at_idx');
            $table->dropIndex('products_category_in_stock_idx');
            $table->dropIndex('products_in_stock_idx');
            $table->dropIndex('products_rating_idx');
            $table->dropIndex('products_price_idx');
        });
    }
};
