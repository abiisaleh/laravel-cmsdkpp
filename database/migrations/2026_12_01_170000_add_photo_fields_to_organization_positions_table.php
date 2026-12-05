<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('organization_positions', function (Blueprint $table) {
            $table->string('foto')->nullable();
            $table->string('avatar_gender', 10)->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('organization_positions', function (Blueprint $table) {
            $table->dropColumn(['foto', 'avatar_gender']);
        });
    }
};
