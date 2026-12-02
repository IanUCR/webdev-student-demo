<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (
            Schema::hasColumn('users', 'userName')
            && ! Schema::hasColumn('users', 'name')
        ) {
            Schema::table('users', function (Blueprint $table) {
                $table->renameColumn('userName', 'name');
            });
        }

        if (! Schema::hasColumn('users', 'coin')) {
            Schema::table('users', function (Blueprint $table) {
                $table->integer('coin')->default(0);
            });
        }
    }

    public function down(): void
    {
        // No revertir automáticamente la normalización de las bases existentes.
    }
};
