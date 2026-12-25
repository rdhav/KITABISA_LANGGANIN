<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\PaymentMethod;
use App\Models\Subscription;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PaymentController extends Controller
{
    // ---------- TAMPILKAN RIWAYAT PEMBAYARAN (READ) ----------
    public function index()
    {
        // 1. Cek login session
        $userId = session('user_id');
        if (!$userId) {
            return redirect('/login')->with('error', 'Silakan login terlebih dahulu.');
        }

        // 2. Ambil riwayat pembayaran, langganan, dan metode milik user
        $payments = Payment::where('user_id', $userId)
            ->orderBy('paid_at', 'desc')
            ->orderBy('id', 'desc')
            ->get();
        $subscriptions = Subscription::where('user_id', $userId)->get();
        $methods = PaymentMethod::where('user_id', $userId)->get();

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

    // ---------- TAMPILKAN FORM CATAT PEMBAYARAN ----------
    public function create(Request $request)
    {
        // 1. Cek login session
        $userId = session('user_id');
        if (!$userId) {
            return redirect('/login')->with('error', 'Silakan login terlebih dahulu.');
        }

        // 2. Ambil hanya langganan aktif dan semua metode pembayaran milik user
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

    // ---------- SIMPAN PEMBAYARAN (TRANSAKSI) ----------
    public function store(Request $request)
    {
        // 1. Cek login session
        $userId = session('user_id');
        if (!$userId) {
            return redirect('/login')->with('error', 'Silakan login terlebih dahulu.');
        }

        // 2. Validasi input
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

        // 3. Pastikan langganan milik user ini dan berstatus aktif
        $subscription = Subscription::where('user_id', $userId)
            ->where('id', $request->subscription_id)
            ->first();

        if (!$subscription) {
            return back()->withErrors(['subscription_id' => 'Langganan tidak valid.'])->withInput();
        }
        if ($subscription->status != 'aktif') {
            return back()->withErrors(['subscription_id' => 'Langganan nonaktif tidak bisa dibayar.'])->withInput();
        }

        // 4. Pastikan metode pembayaran milik user ini
        $method = PaymentMethod::where('user_id', $userId)
            ->where('id', $request->payment_method_id)
            ->first();

        if (!$method) {
            return back()->withErrors(['payment_method_id' => 'Metode pembayaran tidak valid.'])->withInput();
        }

        // 5. Jalankan dua langkah sekaligus dalam transaksi database
        //    (jika salah satu gagal, keduanya dibatalkan)
        DB::beginTransaction();
        try {
            // a. Simpan data pembayaran baru
            $payment = new Payment();
            $payment->user_id = $userId;
            $payment->subscription_id = $subscription->id;
            $payment->payment_method_id = $method->id;
            $payment->amount = $request->amount;
            $payment->paid_at = $request->paid_at;
            $payment->notes = $request->notes;
            $payment->save();

            // b. Majukan tanggal jatuh tempo: bulanan +1 bulan, tahunan +1 tahun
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
