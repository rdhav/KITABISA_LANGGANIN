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
        // Cek login session
        $userId = session('user_id');
        if (!$userId) {
            return redirect('/login')->with('error', 'Akses ditolak! Silakan login terlebih dahulu.');
        }

        // Ambil data user dan siapkan sapaan (maksimal 3 kata pertama dari nama)
        $user = User::find($userId);
        if (!$user) {
            session()->flush();
            return redirect('/login')->with('error', 'Akun tidak ditemukan. Silakan login kembali.');
        }
        $nameParts = explode(' ', $user->name);
        $greetingName = implode(' ', array_slice($nameParts, 0, 3));

        // Hitung total pengeluaran dan jumlah langganan aktif/nonaktif
        $subscriptions = Subscription::where('user_id', $userId)->get();

        $monthlyTotal = 0;
        $yearlyTotal = 0;
        $activeCount = 0;
        $inactiveCount = 0;

        foreach ($subscriptions as $s) {
            if ($s->status == 'aktif') {
                $activeCount = $activeCount + 1;
                $monthlyTotal = $monthlyTotal + $s->monthlyCost();
                $yearlyTotal = $yearlyTotal + $s->yearlyCost();
            } else {
                $inactiveCount = $inactiveCount + 1;
            }
        }

        // Tagihan aktif yang jatuh tempo dalam 7 hari ke depan (termasuk yang terlambat)
        $limit = date('Y-m-d', strtotime('+7 days'));
        $dueSoon = Subscription::where('user_id', $userId)
            ->where('status', 'aktif')
            ->where('next_due_date', '<=', $limit)
            ->orderBy('next_due_date')
            ->get();

        foreach ($dueSoon as $s) {
            $s->days_left = $s->daysLeft();
        }

        // Data grafik donat per kategori
        $categoryData = Category::chartData($userId);
        $categoryLabels = $categoryData['labels'];
        $categoryTotals = $categoryData['totals'];
        $categoryColors = $categoryData['colors'];

        // Enam langganan untuk kartu ringkas (aktif dulu, lalu jatuh tempo terdekat)
        $latestSubscriptions = Subscription::where('user_id', $userId)
            ->orderBy('status')
            ->orderBy('next_due_date')
            ->take(6)
            ->get();

        // Lima pembayaran terakhir, lengkap dengan nama langganan, logo, dan metode
        $payments = Payment::where('user_id', $userId)
            ->orderBy('paid_at', 'desc')
            ->orderBy('id', 'desc')
            ->take(5)
            ->get();

        $subscriptionById = []; // Array dengan kunci id supaya mudah dicari
        foreach ($subscriptions as $s) {
            $subscriptionById[$s->id] = $s;
        }
        $methodById = [];
        foreach (PaymentMethod::where('user_id', $userId)->get() as $m) {
            $methodById[$m->id] = $m;
        }

        foreach ($payments as $payment) {
            $subscription = $subscriptionById[$payment->subscription_id];
            $method = $methodById[$payment->payment_method_id];

            $payment->subscription_name = $subscription->name;
            $payment->subscription_logo = $subscription->logo;
            $payment->method_name = $method->name;
        }

        // Lima langganan dengan total pembayaran terbesar tahun ini
        $yearPayments = Payment::where('user_id', $userId)
            ->whereYear('paid_at', date('Y'))
            ->get();

        $topSubscriptions = [];
        foreach ($subscriptions as $s) {
            $total = 0;
            foreach ($yearPayments as $p) {
                if ($p->subscription_id == $s->id) {
                    $total = $total + $p->amount;
                }
            }

            if ($total > 0) {
                $s->year_total = $total;
                $topSubscriptions[] = $s;
            }
        }

        // Jika belum ada pembayaran tahun ini, pakai langganan aktif terbesar per tahun
        $topYearLabel = 'Terbesar tahun ' . date('Y');
        if (count($topSubscriptions) == 0) {
            $topYearLabel = 'Estimasi terbesar per tahun';
            foreach ($subscriptions as $s) {
                if ($s->status == 'aktif') {
                    $s->year_total = $s->yearlyCost();
                    $topSubscriptions[] = $s;
                }
            }
        }

        // Urutkan dari yang terbesar dan ambil 5 teratas
        $topYearSubscriptions = collect($topSubscriptions)->sortByDesc('year_total')->take(5)->values();

        // Data grafik batang pembayaran 6 bulan terakhir
        $monthlyChart = Payment::lastSixMonths($userId);
        $chartLabels = $monthlyChart['labels'];
        $chartValues = $monthlyChart['values'];

        return view('dashboard', compact(
            'user',
            'greetingName',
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
            'topYearSubscriptions',
            'topYearLabel',
            'chartLabels',
            'chartValues'
        ));
    }
}
