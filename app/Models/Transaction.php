<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Transaction extends Model
{
    protected $fillable = [
        'camera_id',
        'tipe',
        'nama_pelanggan',
        'jumlah',
        'harga_satuan',
        'tanggal',
    ];

    protected function casts(): array
    {
        return [
            // format Y-m-d supaya JSON-nya cocok untuk <input type="date">
            'tanggal' => 'date:Y-m-d',
        ];
    }

    public function camera(): BelongsTo
    {
        return $this->belongsTo(Camera::class);
    }

    // $transaction->total = jumlah x harga satuan
    protected function total(): Attribute
    {
        return Attribute::get(fn () => $this->jumlah * $this->harga_satuan);
    }
}
