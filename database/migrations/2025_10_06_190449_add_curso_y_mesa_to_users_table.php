<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('curso')->nullable();  // Ej: "1ro", "2do", etc.
            $table->integer('mesa')->nullable();  // Ej: 1, 2 o 3
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['curso', 'mesa', 'ha_votado']);
        });
    }
};
