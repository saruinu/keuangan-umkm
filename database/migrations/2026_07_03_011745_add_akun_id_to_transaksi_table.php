<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('transaksi', function (Blueprint $table) {

            $table->foreignId('akun_id')
                ->after('kode')
                ->constrained('akun')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            $table->dropColumn('jenis');
        });
    }

    public function down(): void
    {
        Schema::table('transaksi', function (Blueprint $table) {

            $table->enum('jenis', ['masuk','keluar']);

            $table->dropForeign(['akun_id']);
            $table->dropColumn('akun_id');
        });
    }
};
