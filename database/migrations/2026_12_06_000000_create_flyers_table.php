<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('flyers', function (Blueprint $table) {
            $table->id();
            // Judul hanya untuk admin dan teks alternatif gambar; tidak ditampilkan di beranda.
            $table->string('title');
            $table->string('link')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->date('published_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('flyers');
    }
};
