<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TipeKamar extends Model
{
    use HasFactory;
    protected $table = 'tipe_kamar';
    protected $primaryKey = 'id';

    protected $fillable = [
        'tipe_kamar',
        'harga_sewa',
        'deskripsi',
    ];
    public function kamars()
    {
        return $this->hasMany(Kamar::class, 'tipe_id', 'id'); // Relasi ke kamar
    }
    public function fotos()
    {
        return $this->hasMany(FotoKamar::class, 'tipe_id', 'id');
    }
}
