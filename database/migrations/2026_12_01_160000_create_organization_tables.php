<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('organization_units', function (Blueprint $table) {
            $table->id();
            $table->foreignId('parent_id')->nullable()->constrained('organization_units')->nullOnDelete();
            $table->string('slug')->unique();
            $table->string('name');
            $table->string('type', 32);
            $table->text('summary')->nullable();
            $table->json('responsibilities')->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();

            $table->index(['parent_id', 'sort_order']);
        });

        Schema::create('organization_positions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('organization_unit_id')->constrained()->cascadeOnDelete();
            $table->foreignId('parent_id')->nullable()->constrained('organization_positions')->nullOnDelete();
            $table->string('slug')->unique();
            $table->string('title');
            $table->string('name')->nullable();
            $table->string('nip', 32)->nullable();
            $table->boolean('is_unit_head')->default(false);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();

            $table->index(['organization_unit_id', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('organization_positions');
        Schema::dropIfExists('organization_units');
    }
};
