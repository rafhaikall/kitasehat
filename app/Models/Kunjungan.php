<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kunjungan extends Model
{
    protected $table = 'kunjungans';
    protected $guarded = [];
    public function pasien() { return $this->belongsTo(Pasien::class); }
    public function poli() { return $this->belongsTo(Poli::class); }
    public function dokter() { return $this->belongsTo(Dokter::class); }
    public function reseps() { return $this->hasMany(Resep::class); }
}
