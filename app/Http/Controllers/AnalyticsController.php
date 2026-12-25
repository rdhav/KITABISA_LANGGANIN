<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Payment;
use App\Models\Subscription;

class AnalyticsController extends Controller
{
    public function index()
    {
        // 1. Cek login
        $userId = session('user_id');
        if (!$userId) {
            return redirect('/login')->with('error', 'Silakan login terlebih dahulu.');
        }

        // 2. Ambil langganan aktif dan kategori milik user
        $subscriptions = Subscription::where('user_id', $userId)->where('status', 'aktif')->get();
        $categories    = Category::where('user_id', $userId)->get();

        // 3. Biaya per bulan tiap langganan: tagihan tahunan dibagi 12
        $monthlyTotal = 0;
        foreach ($subscriptions as $s) {
            if ($s->billing_cycle == 'tahunan') {
                $s->monthly_cost = $s->price / 12;
            } else {
                $s->monthly_cost = $s->price;
            }
            $monthlyTotal = $monthlyTotal + $s->monthly_cost;
        }

        // 4. Pengeluaran per bulan menurut kategori (untuk donat)
        $categoryLabels = [];
        $categoryTotals = [];
        $categoryColors = [];
        foreach ($categories as $category) {
            $total = 0;
            foreach ($subscriptions as $s) {
                if ($s->category_id == $category->id) {
                    $total = $total + $s->monthly_cost;
                }
            }
            if ($total > 0) {
                $categoryLabels[] = $category->name;
                $categoryTotals[] = round($total);
                $categoryColors[] = $category->color;
            }
        }

        // 5. Lima langganan dengan biaya per bulan tertinggi
        $topSubscriptions = $subscriptions->sortByDesc('monthly_cost')->take(5);
        $topCost = 0;
        if (count($topSubscriptions) > 0) {
            $topCost = $topSubscriptions->first()->monthly_cost;   // yang pertama = yang termahal
        }

        // 6. Jumlah pembayaran per bulan selama 6 bulan terakhir (untuk grafik batang)
        $monthNames  = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        $chartLabels = [];
        $chartValues = [];
        for ($i = 5; $i >= 0; $i--) {
            $time  = strtotime("first day of -$i month");
            $year  = date('Y', $time);
            $month = date('n', $time);

            $sum = Payment::where('user_id', $userId)
                ->whereYear('paid_at', $year)
                ->whereMonth('paid_at', $month)
                ->sum('amount');

            $chartLabels[] = $monthNames[$month - 1];
            $chartValues[] = (int) $sum;
        }

        // 7. Bulan dengan pembayaran tertinggi (untuk keterangan di bawah judul grafik)
        $highestValue = max($chartValues);
        $highestLabel = $chartLabels[array_search($highestValue, $chartValues)];

        return view('analytics.index', compact(
            'monthlyTotal',
            'categoryLabels',
            'categoryTotals',
            'categoryColors',
            'topSubscriptions',
            'topCost',
            'chartLabels',
            'chartValues',
            'highestValue',
            'highestLabel'
        ));
    }
}
