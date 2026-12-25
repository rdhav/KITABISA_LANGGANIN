<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\PaymentMethod;
use App\Models\Subscription;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PaymentController extends Controller
{
    // ---------- RIWAYAT PEMBAYARAN ----------
    public function index()
    {
        // 1. Cek login
        $userId = session('user_id');
        if (!$userId) {
            return redirect('/login')->with('error', 'Silakan login terlebih dahulu.');
        }

        // 2. Ambil pembayaran milik user, yang terbaru di atas
        $payments      = Payment::where('user_id', $userId)->orderBy('paid_at', 'desc')->orderBy('id', 'desc')->get();
        $subscriptions = Subscription::where('user_id', $userId)->get();
        $methods       = PaymentMethod::where('user_id', $userId)->get();

        // 3. Pasangkan nama langganan, logo, dan nama metode ke tiap pembayaran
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

        return view('payments.index', compact('payments'));
    }

    // ---------- FORM CATAT PEMBAYARAN ----------
    public function create(Request $request)
    {
        $userId = session('user_id');
        if (!$userId) {
            return redirect('/login')->with('error', 'Silakan login terlebih dahulu.');
        }

        // Hanya langganan aktif yang bisa dibayar
        $subscriptions = Subscription::where('user_id', $userId)->where('status', 'aktif')->orderBy('name')->get();
        $methods       = PaymentMethod::where('user_id', $userId)->orderBy('name')->get();

        // Jika datang dari tombol "Catat pembayaran" di dashboard: /payments/create?subscription=3
        $selectedId = $request->query('subscription');

        return view('payments.create', compact('subscriptions', 'methods', 'selectedId'));
    }

    // ---------- SIMPAN PEMBAYARAN (TRANSAKSI) ----------
    public function store(Request $request)
    {
        $userId = session('user_id');
        if (!$userId) {
            return redirect('/login')->with('error', 'Silakan login terlebih dahulu.');
        }

        // 1. Validasi input
        $request->validate([
            'subscription_id'   => ['required'],
            'amount'            => ['required', 'integer', 'min:1'],
            'paid_at'           => ['required', 'date'],
            'payment_method_id' => ['required'],
            'notes'             => ['nullable', 'max:255'],
        ], [
            'required' => ':attribute wajib diisi.',
            'integer'  => ':attribute harus berupa angka bulat.',
            'min'      => ':attribute minimal :min.',
            'date'     => 'Format tanggal :attribute tidak valid.',
            'max'      => ':attribute maksimal :max karakter.',
        ], [
            'subscription_id'   => 'Langganan',
            'amount'            => 'Nominal',
            'paid_at'           => 'Tanggal bayar',
            'payment_method_id' => 'Metode pembayaran',
            'notes'             => 'Catatan',
        ]);

        // 2. Langganan harus milik user ini dan berstatus aktif
        $subscription = Subscription::where('user_id', $userId)->where('id', $request->subscription_id)->first();
        if (!$subscription) {
            return back()->withErrors(['subscription_id' => 'Langganan tidak valid.'])->withInput();
        }
        if ($subscription->status != 'aktif') {
            return back()->withErrors(['subscription_id' => 'Langganan nonaktif tidak bisa dibayar.'])->withInput();
        }

        // 3. Metode pembayaran harus milik user ini
        $method = PaymentMethod::where('user_id', $userId)->where('id', $request->payment_method_id)->first();
        if (!$method) {
            return back()->withErrors(['payment_method_id' => 'Metode pembayaran tidak valid.'])->withInput();
        }

        // 4. Dua langkah dalam satu transaksi: kalau salah satu gagal, dua-duanya dibatalkan
        DB::transaction(function () use ($request, $userId, $subscription, $method) {

            // a. Simpan pembayaran
            $payment                    = new Payment();
            $payment->user_id           = $userId;
            $payment->subscription_id   = $subscription->id;
            $payment->payment_method_id = $method->id;
            $payment->amount            = $request->amount;
            $payment->paid_at           = $request->paid_at;
            $payment->notes             = $request->notes;
            $payment->save();

            // b. Geser jatuh tempo: bulanan maju 1 bulan, tahunan maju 1 tahun
            if ($subscription->billing_cycle == 'bulanan') {
                $subscription->next_due_date = $subscription->next_due_date->copy()->addMonthNoOverflow();
            } else {
                $subscription->next_due_date = $subscription->next_due_date->copy()->addYearNoOverflow();
            }
            $subscription->save();
        });

        return redirect('/payments')->with('success', 'Pembayaran berhasil dicatat. Jatuh tempo berikutnya: ' . $subscription->next_due_date->translatedFormat('d M Y') . '.');
    }
}
