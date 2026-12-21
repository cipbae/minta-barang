<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Permintaan extends Model
{
    protected $fillable = [
        'nomor',
        'bidang_asal_id',
        'bidang_tujuan_id',
        'user_id',
        'uraian',
        'jumlah',
        'satuan',
        'keterangan',
        'status',
    ];

    public function bidangAsal()
    {
        return $this->belongsTo(Bidang::class, 'bidang_asal_id');
    }

    public function bidangTujuan()
    {
        return $this->belongsTo(Bidang::class, 'bidang_tujuan_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
