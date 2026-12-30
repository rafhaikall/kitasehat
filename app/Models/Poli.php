<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Poli extends Model
{
    protected $table = 'polis';
    protected $guarded = [];
    public function dokters() { return $this->hasMany(Dokter::class); }
    public function kunjungans() { return $this->hasMany(Kunjungan::class); }
}
