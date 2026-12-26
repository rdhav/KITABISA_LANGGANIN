<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $casts = [
        'paid_at' => 'date',
    ];

    // Total pembayaran tiap bulan selama 6 bulan terakhir (untuk grafik batang)
    public static function lastSixMonths($userId)
    {
        $monthNames = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        $labels = [];
        $values = [];

        for ($i = 5; $i >= 0; $i--) {
            $time  = strtotime("first day of -$i month");
            $year  = date('Y', $time);
            $month = date('n', $time);

            $sum = Payment::where('user_id', $userId)
                ->whereYear('paid_at', $year)
                ->whereMonth('paid_at', $month)
                ->sum('amount');

            $labels[] = $monthNames[$month - 1];
            $values[] = (int) $sum;
        }

        return ['labels' => $labels, 'values' => $values];
    }
}
