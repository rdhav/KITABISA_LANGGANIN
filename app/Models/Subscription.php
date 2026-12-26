<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Subscription extends Model
{
    // Kolom tanggal dibaca sebagai tanggal (bisa ->format(), ->translatedFormat(), ->copy())
    protected $casts = [
        'start_date'    => 'date',
        'next_due_date' => 'date',
    ];

    // Biaya per bulan: tagihan tahunan dibagi 12
    public function monthlyCost()
    {
        if ($this->billing_cycle == 'tahunan') {
            return $this->price / 12;
        }

        return $this->price;
    }

    // Biaya per tahun: tagihan bulanan dikali 12
    public function yearlyCost()
    {
        if ($this->billing_cycle == 'bulanan') {
            return $this->price * 12;
        }

        return $this->price;
    }

    // Sisa hari sampai jatuh tempo (negatif berarti sudah lewat)
    public function daysLeft()
    {
        $today = strtotime(date('Y-m-d'));
        $due   = strtotime($this->next_due_date->format('Y-m-d'));

        return (int) round(($due - $today) / 86400); // 1 hari = 86400 detik
    }
}
