<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('polis', function (Blueprint $t) {
            $t->id();
            $t->string('kode_poli', 10)->unique();
            $t->string('nama_poli');
            $t->integer('kuota_harian')->default(30);
            $t->text('deskripsi')->nullable();
            $t->timestamps();
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('polis');
    }
};
