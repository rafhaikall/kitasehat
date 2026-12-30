<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('dokters', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->foreignId('poli_id')->constrained('polis')->cascadeOnDelete();
            $t->string('nip')->nullable();
            $t->string('spesialis');
            $t->string('jadwal_praktik');
            $t->boolean('status_aktif')->default(true);
            $t->timestamps();
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('dokters');
    }
};
