<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FotoKamar extends Model
{
    use HasFactory;
    protected $table = 'foto_kamar';
    protected $primaryKey = 'id';

    protected $fillable = [
        'tipe_id',
        'file_name',
    ];
    public function tipeKamar()
    {
        return $this->belongsTo(Kamar::class, 'tipe_id', 'id'); // Relasi ke kamar
    }
}
