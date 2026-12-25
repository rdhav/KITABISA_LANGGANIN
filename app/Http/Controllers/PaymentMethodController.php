<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\PaymentMethod;
use App\Models\Subscription;
use Illuminate\Http\Request;

class PaymentMethodController extends Controller
{
    // ---------- TAMPILKAN SEMUA METODE PEMBAYARAN (READ) ----------
    public function index()
    {
        // 1. Cek login session
        $userId = session('user_id');
        if (!$userId) {
            return redirect('/login')->with('error', 'Silakan login terlebih dahulu.');
        }

        // 2. Ambil semua metode pembayaran milik user ini
        $methods = PaymentMethod::where('user_id', $userId)
            ->orderBy('name')
            ->get();

        return view('payment-methods.index', compact('methods'));
    }

    // ---------- SIMPAN METODE BARU (CREATE) ----------
    public function store(Request $request)
    {
        // 1. Cek login session
        $userId = session('user_id');
        if (!$userId) {
            return redirect('/login')->with('error', 'Silakan login terlebih dahulu.');
        }

        // 2. Validasi input
        $request->validate([
            'name' => 'required|max:50',
            'type' => 'required|in:bank,e-wallet',
            'logo' => 'nullable|url|max:500',
            'account_note' => 'nullable|max:100',
        ], [
            'required' => ':attribute wajib diisi.',
            'max' => ':attribute maksimal :max karakter.',
            'in' => 'Pilih salah satu jenis.',
            'url' => 'Link gambar harus diawali http:// atau https://.',
        ], [
            'name' => 'Nama',
            'type' => 'Jenis',
            'logo' => 'Link gambar logo',
            'account_note' => 'Catatan akun',
        ]);

        // 3. Simpan ke database
        $method = new PaymentMethod();
        $method->user_id = $userId;
        $method->name = $request->name;
        $method->type = $request->type;
        $method->logo = $request->logo;
        $method->account_note = $request->account_note;
        $method->save();

        return redirect('/payment-methods')->with('success', 'Metode pembayaran berhasil ditambahkan.');
    }

    // ---------- TAMPILKAN FORM EDIT ----------
    public function edit($id)
    {
        // 1. Cek login session
        $userId = session('user_id');
        if (!$userId) {
            return redirect('/login')->with('error', 'Silakan login terlebih dahulu.');
        }

        // 2. Cari metode pembayaran milik user ini
        $method = PaymentMethod::where('user_id', $userId)
            ->where('id', $id)
            ->first();

        if (!$method) {
            return redirect('/payment-methods')->with('error', 'Metode pembayaran tidak ditemukan.');
        }

        // 3. Ambil langganan yang memakai metode ini
        $subscriptions = Subscription::where('payment_method_id', $method->id)->get();

        return view('payment-methods.edit', compact('method', 'subscriptions'));
    }

    // ---------- PROSES UPDATE METODE ----------
    public function update(Request $request, $id)
    {
        // 1. Cek login session
        $userId = session('user_id');
        if (!$userId) {
            return redirect('/login')->with('error', 'Silakan login terlebih dahulu.');
        }

        // 2. Cari metode pembayaran milik user ini
        $method = PaymentMethod::where('user_id', $userId)
            ->where('id', $id)
            ->first();

        if (!$method) {
            return redirect('/payment-methods')->with('error', 'Metode pembayaran tidak ditemukan.');
        }

        // 3. Validasi input
        $request->validate([
            'name' => 'required|max:50',
            'type' => 'required|in:bank,e-wallet',
            'logo' => 'nullable|url|max:500',
            'account_note' => 'nullable|max:100',
        ], [
            'required' => ':attribute wajib diisi.',
            'max' => ':attribute maksimal :max karakter.',
            'in' => 'Pilih salah satu jenis.',
            'url' => 'Link gambar harus diawali http:// atau https://.',
        ], [
            'name' => 'Nama',
            'type' => 'Jenis',
            'logo' => 'Link gambar logo',
            'account_note' => 'Catatan akun',
        ]);

        // 4. Simpan perubahan
        $method->name = $request->name;
        $method->type = $request->type;
        $method->logo = $request->logo;
        $method->account_note = $request->account_note;
        $method->save();

        return redirect('/payment-methods')->with('success', 'Metode pembayaran berhasil diperbarui.');
    }

    // ---------- HAPUS METODE (DELETE) ----------
    public function destroy($id)
    {
        // 1. Cek login session
        $userId = session('user_id');
        if (!$userId) {
            return redirect('/login')->with('error', 'Silakan login terlebih dahulu.');
        }

        // 2. Cari metode pembayaran milik user ini
        $method = PaymentMethod::where('user_id', $userId)
            ->where('id', $id)
            ->first();

        if (!$method) {
            return redirect('/payment-methods')->with('error', 'Metode pembayaran tidak ditemukan.');
        }

        // 3. Metode yang masih dipakai langganan atau pembayaran tidak boleh dihapus
        $usedBySubscriptions = Subscription::where('payment_method_id', $method->id)->count();
        $usedByPayments = Payment::where('payment_method_id', $method->id)->count();

        if ($usedBySubscriptions > 0 || $usedByPayments > 0) {
            return back()->with('error', 'Metode ini masih dipakai langganan atau riwayat pembayaran, tidak bisa dihapus.');
        }

        // 4. Hapus metode pembayaran
        $method->delete();

        return redirect('/payment-methods')->with('success', 'Metode pembayaran berhasil dihapus.');
    }
}
