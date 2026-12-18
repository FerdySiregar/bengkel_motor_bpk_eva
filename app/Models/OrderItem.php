<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    protected $fillable = [
        'service_order_id', 'sparepart_id', 'qty', 
        'harga_satuan_snapshot', 'subtotal'
    ];

    public function serviceOrder()
    {
        return $this->belongsTo(ServiceOrder::class);
    }

    public function sparepart()
    {
        return $this->belongsTo(Sparepart::class);
    }
}
    