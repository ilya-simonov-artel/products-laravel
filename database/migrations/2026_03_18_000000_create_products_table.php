<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table): void {
            $table->id();
            $table->string('name');
            $table->text('content');
            $table->decimal('price', 10, 2);
            $table->boolean('in_stock')->default(true);
            $table->foreignId('category_id')->constrained()->restrictOnDelete();
            $table->timestamps();

            $table->index(['category_id', 'in_stock', 'id'], 'products_category_stock_id_idx');
            $table->index(['in_stock', 'id'], 'products_stock_id_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
