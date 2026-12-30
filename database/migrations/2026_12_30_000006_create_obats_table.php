<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('obats', function (Blueprint $t) {
            $t->id();
            $t->string('nama_obat');
            $t->string('satuan');
            $t->integer('stok')->default(100);
            $t->date('kedaluwarsa')->nullable();
            $t->timestamps();
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('obats');
    }
};
