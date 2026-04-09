<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kamar extends Model
{
    use HasFactory;

    protected $table = 'kamar';
    protected $primaryKey = 'nomor_kamar';

    protected $fillable = [
        'tipe_id',
        'nomor_kamar',
        'status',
    ];
    
    public function tipeKamar()
    {
        return $this->belongsTo(TipeKamar::class, 'tipe_id', 'id');
    }
}
