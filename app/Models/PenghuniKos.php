<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PenghuniKos extends Model
{
    use HasFactory;
    protected $table = 'penghuni_kos';
    protected $primaryKey = 'penghuni_id';

    protected $fillable = [
        'penghuni_id',
        'users_id',
        'tanggal_masuk',
        'nomor_kamar',
    ];
    public function transaksi()
    {
        return $this->hasMany(Transaksi::class, 'penghuni_id', 'penghuni_id'); // Pastikan 'penghuni_id' sesuai dengan kolom yang ada di tabel
    }
    public function user()
    {
        return $this->belongsTo(User::class, 'users_id', 'users_id');
    }
    public function kamar()
    {
        return $this->belongsTo(Kamar::class, 'nomor_kamar', 'nomor_kamar');
    }
}
