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
        // 1. Cek login session
        $userId = session('user_id');
        if (!$userId) {
            return redirect('/login')->with('error', 'Akses ditolak! Silakan login terlebih dahulu.');
        }

        // 2. Ambil data user dari database
        $user = User::find($userId);
        if (!$user) {
            session()->flush();
            return redirect('/login')->with('error', 'Akun tidak ditemukan. Silakan login kembali.');
        }

        // Ambil maksimal 3 kata pertama dari nama untuk sapaan di dashboard
        $pecahNama = explode(' ', $user->name);
        $tigaNama = implode(' ', array_slice($pecahNama, 0, 3));

        // 3. Ambil semua langganan dan kategori milik user
        $subscriptions = Subscription::where('user_id', $userId)->get();
        $categories = Category::where('user_id', $userId)->get();

        // 4. Hitung total pengeluaran per bulan, per tahun, jumlah aktif & nonaktif
        $monthlyTotal = 0;
        $yearlyTotal = 0;
        $activeCount = 0;
        $inactiveCount = 0;

        foreach ($subscriptions as $s) {
            if ($s->status == 'aktif') {
                $activeCount = $activeCount + 1;

                if ($s->billing_cycle == 'tahunan') {
                    // Tagihan tahunan dibagi 12 agar didapat biaya per bulan
                    $monthlyTotal = $monthlyTotal + ($s->price / 12);
                    $yearlyTotal = $yearlyTotal + $s->price;
                } else {
                    $monthlyTotal = $monthlyTotal + $s->price;
                    $yearlyTotal = $yearlyTotal + ($s->price * 12);
                }
            } else {
                $inactiveCount = $inactiveCount + 1;
            }
        }

        // 5. Ambil tagihan aktif yang jatuh tempo dalam 7 hari ke depan (termasuk yang terlambat)
        $today = date('Y-m-d');
        $limit = date('Y-m-d', strtotime('+7 days'));

        $dueSoon = Subscription::where('user_id', $userId)
            ->where('status', 'aktif')
            ->where('next_due_date', '<=', $limit)
            ->orderBy('next_due_date')
            ->get();

        // Hitung selisih hari jatuh tempo (1 hari = 86400 detik)
        foreach ($dueSoon as $s) {
            $selisihDetik = strtotime($s->next_due_date->format('Y-m-d')) - strtotime($today);
            $s->days_left = (int) round($selisihDetik / 86400);
        }

        // 6. Hitung pengeluaran per bulan berdasarkan kategori (untuk grafik donat)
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

        // 7. Ambil maksimal 6 langganan untuk kartu ringkas
        $latestSubscriptions = Subscription::where('user_id', $userId)
            ->orderBy('status')
            ->orderBy('next_due_date')
            ->take(6)
            ->get();

        // 8. Ambil 5 pembayaran terakhir beserta nama langganan, logo, dan metode
        $methods = PaymentMethod::where('user_id', $userId)->get();
        $payments = Payment::where('user_id', $userId)
            ->orderBy('paid_at', 'desc')
            ->orderBy('id', 'desc')
            ->take(5)
            ->get();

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

        // 9. Hitung total pembayaran selama 6 bulan terakhir (untuk grafik batang)
        $monthNames = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        $chartLabels = [];
        $chartValues = [];

        for ($i = 5; $i >= 0; $i--) {
            $time = strtotime("first day of -$i month");
            $year = date('Y', $time);
            $month = date('n', $time);

            $sum = Payment::where('user_id', $userId)
                ->whereYear('paid_at', $year)
                ->whereMonth('paid_at', $month)
                ->sum('amount');

            $chartLabels[] = $monthNames[$month - 1];
            $chartValues[] = (int) $sum;
        }

        // Kirim semua data ke view dashboard.blade.php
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
