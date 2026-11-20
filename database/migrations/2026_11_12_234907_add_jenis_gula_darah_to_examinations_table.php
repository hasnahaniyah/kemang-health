<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('examinations', function (Blueprint $table) {
            $table->enum('jenis_gula_darah', ['puasa', 'sewaktu'])
                  ->default('puasa')
                  ->after('tanggal_periksa');
        });
    }

    public function down(): void
    {
        Schema::table('examinations', function (Blueprint $table) {
            $table->dropColumn('jenis_gula_darah');
        });
    }
};