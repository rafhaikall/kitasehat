<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('reseps', function (Blueprint $t) {
            $t->id();
            $t->foreignId('kunjungan_id')->constrained('kunjungans')->cascadeOnDelete();
            $t->foreignId('obat_id')->constrained('obats')->cascadeOnDelete();
            $t->integer('jumlah');
            $t->string('aturan_pakai');
            $t->timestamps();
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('reseps');
    }
};
