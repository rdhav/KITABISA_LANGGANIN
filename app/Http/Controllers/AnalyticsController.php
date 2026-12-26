<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Payment;
use App\Models\Subscription;

class AnalyticsController extends Controller
{
    public function index()
    {
        // Cek login session
        $userId = session('user_id');
        if (!$userId) {
            return redirect('/login')->with('error', 'Silakan login terlebih dahulu.');
        }

        // Ambil langganan aktif milik user dan hitung biaya per bulan tiap langganan
        $subscriptions = Subscription::where('user_id', $userId)->where('status', 'aktif')->get();

        $monthlyTotal = 0;
        foreach ($subscriptions as $s) {
            $s->monthly_cost = $s->monthlyCost();
            $monthlyTotal = $monthlyTotal + $s->monthly_cost;
        }

        // Data grafik donat per kategori
        $categoryData = Category::chartData($userId);
        $categoryLabels = $categoryData['labels'];
        $categoryTotals = $categoryData['totals'];
        $categoryColors = $categoryData['colors'];

        // Urutkan dari yang termahal dan ambil 5 langganan teratas
        $topSubscriptions = $subscriptions->sortByDesc('monthly_cost')->take(5);
        foreach ($topSubscriptions as $s) {
            $s->percent = round($s->monthly_cost / $topSubscriptions->first()->monthly_cost * 100);
        }

        // Data grafik batang pembayaran 6 bulan terakhir
        $monthlyChart = Payment::lastSixMonths($userId);
        $chartLabels = $monthlyChart['labels'];
        $chartValues = $monthlyChart['values'];

        // Bulan dengan pembayaran tertinggi
        $highestValue = max($chartValues);
        $highestLabel = $chartLabels[array_search($highestValue, $chartValues)];

        return view('analytics.index', compact(
            'monthlyTotal',
            'categoryLabels',
            'categoryTotals',
            'categoryColors',
            'topSubscriptions',
            'chartLabels',
            'chartValues',
            'highestValue',
            'highestLabel'
        ));
    }
}
