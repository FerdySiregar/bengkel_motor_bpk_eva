<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ServiceOrder extends Model
{
    protected $fillable = [
        'user_id', 'mekanik_id', 'kode_nota', 'nama_pelanggan',
        'jenis_transaksi', 'format_nota', 'biaya_jasa', 
        'total_harga', 'tanggal_transaksi'
    ];

    public function kasir()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function mekanik()
    {
        return $this->belongsTo(User::class, 'mekanik_id');
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }
}
