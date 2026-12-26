<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\PaymentMethod;
use App\Models\Subscription;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PaymentController extends Controller
{
    // Tampilkan riwayat pembayaran
    public function index()
    {
        // Cek login session
        $userId = session('user_id');
        if (!$userId) {
            return redirect('/login')->with('error', 'Silakan login terlebih dahulu.');
        }

        // Ambil riwayat pembayaran, langganan, dan metode milik user
        $payments = Payment::where('user_id', $userId)
            ->orderBy('paid_at', 'desc')
            ->orderBy('id', 'desc')
            ->get();
        $subscriptions = Subscription::where('user_id', $userId)->get();
        $methods = PaymentMethod::where('user_id', $userId)->get();

        // Simpan langganan dan metode dalam array dengan kunci id supaya mudah dicari
        $subscriptionById = [];
        foreach ($subscriptions as $s) {
            $subscriptionById[$s->id] = $s;
        }
        $methodById = [];
        foreach ($methods as $m) {
            $methodById[$m->id] = $m;
        }

        // Tempel nama langganan, logo, dan nama metode ke tiap pembayaran
        foreach ($payments as $payment) {
            $subscription = $subscriptionById[$payment->subscription_id];
            $method = $methodById[$payment->payment_method_id];

            $payment->subscription_name = $subscription->name;
            $payment->subscription_logo = $subscription->logo;
            $payment->method_name = $method->name;
        }

        return view('payments.index', compact('payments'));
    }

    // Tampilkan form catat pembayaran
    public function create(Request $request)
    {
        // Cek login session
        $userId = session('user_id');
        if (!$userId) {
            return redirect('/login')->with('error', 'Silakan login terlebih dahulu.');
        }

        // Ambil hanya langganan aktif dan semua metode pembayaran milik user
        $subscriptions = Subscription::where('user_id', $userId)
            ->where('status', 'aktif')
            ->orderBy('name')
            ->get();
        $methods = PaymentMethod::where('user_id', $userId)
            ->orderBy('name')
            ->get();

        // Jika datang dari tombol "Catat pembayaran" di dashboard (?subscription=3)
        $selectedId = $request->query('subscription');

        return view('payments.create', compact('subscriptions', 'methods', 'selectedId'));
    }

    // Simpan pembayaran dalam transaksi database
    public function store(Request $request)
    {
        // Cek login session
        $userId = session('user_id');
        if (!$userId) {
            return redirect('/login')->with('error', 'Silakan login terlebih dahulu.');
        }

        // Validasi input
        $request->validate([
            'subscription_id' => 'required',
            'amount' => 'required|integer|min:1',
            'paid_at' => 'required|date',
            'payment_method_id' => 'required',
            'notes' => 'nullable|max:255',
        ], [
            'required' => ':attribute wajib diisi.',
            'integer' => ':attribute harus berupa angka bulat.',
            'min' => ':attribute minimal :min.',
            'date' => 'Format tanggal :attribute tidak valid.',
            'max' => ':attribute maksimal :max karakter.',
        ], [
            'subscription_id' => 'Langganan',
            'amount' => 'Nominal',
            'paid_at' => 'Tanggal bayar',
            'payment_method_id' => 'Metode pembayaran',
            'notes' => 'Catatan',
        ]);

        // Pastikan langganan milik user ini dan berstatus aktif
        $subscription = Subscription::where('user_id', $userId)
            ->where('id', $request->subscription_id)
            ->first();

        if (!$subscription) {
            return back()->withErrors(['subscription_id' => 'Langganan tidak valid.'])->withInput();
        }
        if ($subscription->status != 'aktif') {
            return back()->withErrors(['subscription_id' => 'Langganan nonaktif tidak bisa dibayar.'])->withInput();
        }

        // Pastikan metode pembayaran milik user ini
        $method = PaymentMethod::where('user_id', $userId)
            ->where('id', $request->payment_method_id)
            ->first();

        if (!$method) {
            return back()->withErrors(['payment_method_id' => 'Metode pembayaran tidak valid.'])->withInput();
        }

        // Jalankan dua langkah sekaligus dalam transaksi database (jika salah satu gagal, keduanya dibatalkan)
        DB::beginTransaction();
        try {
            // Simpan data pembayaran baru
            $payment = new Payment();
            $payment->user_id = $userId;
            $payment->subscription_id = $subscription->id;
            $payment->payment_method_id = $method->id;
            $payment->amount = $request->amount;
            $payment->paid_at = $request->paid_at;
            $payment->notes = $request->notes;
            $payment->save();

            // Majukan tanggal jatuh tempo: bulanan +1 bulan, tahunan +1 tahun
            if ($subscription->billing_cycle == 'bulanan') {
                $subscription->next_due_date = $subscription->next_due_date->copy()->addMonthNoOverflow();
            } else {
                $subscription->next_due_date = $subscription->next_due_date->copy()->addYearNoOverflow();
            }
            $subscription->save();

            // Jika kedua langkah sukses, simpan permanen
            DB::commit();
        } catch (\Exception $e) {
            // Jika terjadi error, batalkan semua perubahan di atas
            DB::rollBack();

            return back()
                ->with('error', 'Terjadi kesalahan saat menyimpan pembayaran.')
                ->withInput();
        }

        $tanggalBaru = $subscription->next_due_date->translatedFormat('d M Y');

        return redirect('/payments')->with(
            'success',
            'Pembayaran berhasil dicatat. Jatuh tempo berikutnya: ' . $tanggalBaru . '.'
        );
    }
}
