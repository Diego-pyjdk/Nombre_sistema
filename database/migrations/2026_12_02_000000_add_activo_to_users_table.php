<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $existeActivo = Schema::hasColumn('users', 'activo');

        Schema::table('users', function (Blueprint $table) use ($existeActivo) {
            $activo = $table->boolean('activo')->default(true);

            if ($existeActivo) {
                $activo->change();
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('activo');
        });
    }
};
