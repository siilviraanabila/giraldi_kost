<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    protected $table = 'transaksi';
    protected $primaryKey = 'transaksi_id';

    protected $fillable = [
        'users_id',
        'tanggal',
        'status_pembayaran',
    ];
    public function penghuni()
    {
        return $this->belongsTo(PenghuniKos::class, 'users_id', 'users_id'); 
    }
    public function user()
    {
        return $this->belongsTo(User::class, 'users_id', 'users_id');
    }
    public function keuangan()
    {
        return $this->hasOne(Keuangan::class, 'transaksi_id', 'transaksi_id');
    }

    use HasFactory;
}
