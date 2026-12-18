<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('district_id')->constrained()->cascadeOnDelete();
            $table->string('sector');
            $table->string('name');
            $table->decimal('amount', 15, 2)->default(0);
            $table->string('year');
            $table->timestamps();

            $table->unique(['district_id', 'sector', 'name', 'year'], 'products_district_item_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};