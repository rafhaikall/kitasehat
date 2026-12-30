<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Dokter extends Model
{
    protected $table = 'dokters';
    protected $guarded = [];
    public function user() { return $this->belongsTo(User::class); }
    public function poli() { return $this->belongsTo(Poli::class); }
    public function kunjungans() { return $this->hasMany(Kunjungan::class); }
}
