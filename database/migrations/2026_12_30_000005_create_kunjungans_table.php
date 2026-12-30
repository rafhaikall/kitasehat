<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('kunjungans', function (Blueprint $t) {
            $t->id();
            $t->string('kode_tiket')->unique();
            $t->integer('nomor_antrean');
            $t->foreignId('pasien_id')->constrained('pasiens')->cascadeOnDelete();
            $t->foreignId('poli_id')->constrained('polis')->cascadeOnDelete();
            $t->foreignId('dokter_id')->nullable()->constrained('dokters');
            $t->date('tanggal_kunjungan');
            $t->string('sesi')->nullable();
            $t->enum('jenis_bayar', ['BPJS', 'UMUM']);
            $t->text('keluhan_awal');
            $t->string('tekanan_darah')->nullable();
            $t->decimal('suhu_tubuh', 4, 1)->nullable();
            $t->integer('berat_badan')->nullable();
            $t->integer('tinggi_badan')->nullable();
            $t->text('catatan')->nullable();
            $t->text('diagnosa')->nullable();
            $t->text('tindakan')->nullable();
            $t->text('hasil_lab')->nullable();
            $t->timestamp('dipanggil_at')->nullable();
            $t->string('status')->default('menunggu_checkin');
            $t->timestamps();
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('kunjungans');
    }
};
