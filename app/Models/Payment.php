<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    // Menghubungkan Model ini ke tabel 'payments' di database
    protected $table = 'payments';

    // Ubah kolom tanggal menjadi objek tanggal agar bisa memakai format() di View
    protected $casts = [
        'paid_at' => 'date',
    ];
}
