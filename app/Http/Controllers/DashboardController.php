<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Payment;
use App\Models\PaymentMethod;
use App\Models\Subscription;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        // 1. Cek login
        $userId = session('user_id');
        if (!$userId) {
            return redirect('/login')->with('error', 'Akses ditolak! Silakan login terlebih dahulu.');
        }

        $user      = User::find($userId);
        $nama = explode(' ', $user->name);
        $tigaNama = implode(' ', array_slice($nama, 0, 3));

        $subscriptions = Subscription::where('user_id', $userId)->get();
        $categories    = Category::where('user_id', $userId)->get();

        // 2. Total pengeluaran: tagihan tahunan dibagi 12 untuk hitungan bulanan
        $monthlyTotal  = 0;
        $yearlyTotal   = 0;
        $activeCount   = 0;
        $inactiveCount = 0;
        foreach ($subscriptions as $s) {
            if ($s->status == 'aktif') {
                $activeCount = $activeCount + 1;
                if ($s->billing_cycle == 'tahunan') {
                    $monthlyTotal = $monthlyTotal + ($s->price / 12);
                    $yearlyTotal  = $yearlyTotal + $s->price;
                } else {
                    $monthlyTotal = $monthlyTotal + $s->price;
                    $yearlyTotal  = $yearlyTotal + ($s->price * 12);
                }
            } else {
                $inactiveCount = $inactiveCount + 1;
            }
        }

        // 3. Jatuh tempo 7 hari ke depan (termasuk yang sudah lewat), hanya langganan aktif
        $today = date('Y-m-d');
        $limit = date('Y-m-d', strtotime('+7 days'));
        $dueSoon = Subscription::where('user_id', $userId)
            ->where('status', 'aktif')
            ->where('next_due_date', '<=', $limit)
            ->orderBy('next_due_date')
            ->get();
        foreach ($dueSoon as $s) {
            // selisih hari: negatif berarti sudah lewat
            $s->days_left = (int) round((strtotime($s->next_due_date->format('Y-m-d')) - strtotime($today)) / 86400);
        }

        // 4. Pengeluaran per bulan menurut kategori (untuk grafik donat)
        $categoryLabels = [];
        $categoryTotals = [];
        $categoryColors = [];
        foreach ($categories as $category) {
            $total = 0;
            foreach ($subscriptions as $s) {
                if ($s->category_id == $category->id && $s->status == 'aktif') {
                    if ($s->billing_cycle == 'tahunan') {
                        $total = $total + ($s->price / 12);
                    } else {
                        $total = $total + $s->price;
                    }
                }
            }
            if ($total > 0) {
                $categoryLabels[] = $category->name;
                $categoryTotals[] = round($total);
                $categoryColors[] = $category->color;
            }
        }

        // 5. Enam langganan untuk kartu ringkas (aktif dulu, lalu jatuh tempo terdekat)
        $latestSubscriptions = Subscription::where('user_id', $userId)
            ->orderBy('status')
            ->orderBy('next_due_date')
            ->take(6)
            ->get();

        // 6. Lima pembayaran terakhir, lengkap dengan nama langganan, logo, dan metode
        $methods  = PaymentMethod::where('user_id', $userId)->get();
        $payments = Payment::where('user_id', $userId)->orderBy('paid_at', 'desc')->orderBy('id', 'desc')->take(5)->get();
        foreach ($payments as $payment) {
            foreach ($subscriptions as $s) {
                if ($s->id == $payment->subscription_id) {
                    $payment->subscription_name = $s->name;
                    $payment->subscription_logo = $s->logo;
                }
            }
            foreach ($methods as $m) {
                if ($m->id == $payment->payment_method_id) {
                    $payment->method_name = $m->name;
                }
            }
        }

        // 7. Jumlah pembayaran per bulan selama 6 bulan terakhir (untuk grafik batang)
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

        return view('dashboard', compact(
            'user',
            'tigaNama',
            'monthlyTotal',
            'yearlyTotal',
            'activeCount',
            'inactiveCount',
            'dueSoon',
            'categoryLabels',
            'categoryTotals',
            'categoryColors',
            'latestSubscriptions',
            'payments',
            'chartLabels',
            'chartValues'
        ));
    }
}
