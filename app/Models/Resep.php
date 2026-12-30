<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Resep extends Model
{
    protected $table = 'reseps';
    protected $guarded = [];
    public function kunjungan() { return $this->belongsTo(Kunjungan::class); }
    public function obat() { return $this->belongsTo(Obat::class); }
}
