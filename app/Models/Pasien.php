<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pasien extends Model
{
    protected $table = 'pasiens';
    protected $guarded = [];
    public function user() { return $this->belongsTo(User::class); }
    public function kunjungans() { return $this->hasMany(Kunjungan::class); }
}
