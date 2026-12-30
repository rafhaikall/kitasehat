<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('pasiens', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->string('nik', 16)->unique();
            $t->string('no_bpjs', 20)->nullable();
            $t->string('nama_lengkap');
            $t->date('tanggal_lahir');
            $t->enum('jenis_kelamin', ['L', 'P']);
            $t->text('alamat');
            $t->timestamps();
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('pasiens');
    }
};
