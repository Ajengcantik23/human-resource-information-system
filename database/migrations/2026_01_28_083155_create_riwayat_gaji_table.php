<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('riwayat_gaji', function (Blueprint $table) {
            $table->id();

            $table->foreignId('pegawai_id')
                  ->constrained('pegawai')
                  ->onDelete('cascade');

            $table->date('tmt_gaji');          // TMT gaji baru
            $table->bigInteger('gaji_lama');   // gaji sebelum naik
            $table->bigInteger('gaji_baru');   // gaji setelah naik
            $table->string('jenis_kenaikan');  // KGB / Pangkat / dll
            $table->text('keterangan')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('riwayat_gaji');
    }
};
