<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->integer('stock')->default(0)->after('price');
            $table->string('sku')->unique()->nullable()->after('id');
            $table->string('category')->nullable()->after('description');
            $table->boolean('featured')->default(false)->after('stock');
            $table->boolean('active')->default(true)->after('featured');
            $table->decimal('discount_price', 10, 2)->nullable()->after('price');
            $table->index('category');
            $table->index('active');
            $table->index('featured');
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['stock', 'sku', 'category', 'featured', 'active', 'discount_price']);
        });
    }
};
