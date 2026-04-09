<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Keuangan extends Model
{
    use HasFactory;
    protected $table = 'keuangan';
    protected $primaryKey = 'id';

    protected $fillable = [
        'tipe',
        'kategori_id',
        'deskripsi',
        'jumlah',
        'metode_pembayaran',
        'tanggal',
        'bukti_pembayaran',
        'transaksi_id',
    ];
    public function kategori()
    {
        return $this->belongsTo(KategoriKeuangan::class, 'kategori_id');
    }
}
