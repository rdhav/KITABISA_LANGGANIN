<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Subscription extends Model
{
    // Menghubungkan Model ini ke tabel 'subscriptions' di database
    protected $table = 'subscriptions';

    // Ubah kolom tanggal menjadi objek tanggal agar bisa memakai format() di View
    protected $casts = [
        'start_date' => 'date',
        'next_due_date' => 'date',
    ];
}
