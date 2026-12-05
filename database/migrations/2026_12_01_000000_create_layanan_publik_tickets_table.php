<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('layanan_publik_tickets', function (Blueprint $table) {
            $table->id();
            $table->string('ticket_number', 40)->unique();
            $table->string('nama', 120);
            $table->string('email')->nullable();
            $table->string('telepon', 30);
            $table->string('jenis_layanan', 60);
            $table->text('uraian');
            $table->string('status', 30)->default('diterima');
            $table->timestamps();

            $table->index(['status', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('layanan_publik_tickets');
    }
};
