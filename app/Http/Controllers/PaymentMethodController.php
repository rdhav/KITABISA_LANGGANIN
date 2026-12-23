<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\PaymentMethod;
use App\Models\Subscription;
use Illuminate\Http\Request;

class PaymentMethodController extends Controller
{
    // ---------- HALAMAN METODE PEMBAYARAN ----------
    public function index()
    {
        $userId = session('user_id');
        if (!$userId) {
            return redirect('/login')->with('error', 'Silakan login terlebih dahulu.');
        }

        $methods = PaymentMethod::where('user_id', $userId)->orderBy('name')->get();

        return view('payment-methods.index', compact('methods'));
    }

    // ---------- TAMBAH ----------
    public function store(Request $request)
    {
        $userId = session('user_id');
        if (!$userId) {
            return redirect('/login')->with('error', 'Silakan login terlebih dahulu.');
        }

        // 1. Validasi input
        $request->validate([
            'name'         => ['required', 'max:50'],
            'type'         => ['required', 'in:bank,e-wallet'],
            'logo'         => ['nullable', 'url', 'max:500'],
            'account_note' => ['nullable', 'max:100'],
        ], [
            'required' => ':attribute wajib diisi.',
            'max'      => ':attribute maksimal :max karakter.',
            'in'       => 'Pilih salah satu jenis.',
            'url'      => 'Link gambar harus diawali http:// atau https://.',
        ], [
            'name'         => 'Nama',
            'type'         => 'Jenis',
            'logo'         => 'Link gambar logo',
            'account_note' => 'Catatan akun',
        ]);

        // 2. Simpan
        $method               = new PaymentMethod();
        $method->user_id      = $userId;
        $method->name         = $request->name;
        $method->type         = $request->type;
        $method->logo         = $request->logo;
        $method->account_note = $request->account_note;
        $method->save();

        return redirect('/payment-methods')->with('success', 'Metode pembayaran berhasil ditambahkan.');
    }

    // ---------- EDIT ----------
    public function edit($id)
    {
        $userId = session('user_id');
        if (!$userId) {
            return redirect('/login')->with('error', 'Silakan login terlebih dahulu.');
        }

        $method = PaymentMethod::where('user_id', $userId)->where('id', $id)->first();
        if (!$method) {
            return redirect('/payment-methods')->with('error', 'Metode pembayaran tidak ditemukan.');
        }

        // Langganan yang memakai metode ini
        $subscriptions = Subscription::where('payment_method_id', $method->id)->get();

        return view('payment-methods.edit', compact('method', 'subscriptions'));
    }

    // ---------- UPDATE ----------
    public function update(Request $request, $id)
    {
        $userId = session('user_id');
        if (!$userId) {
            return redirect('/login')->with('error', 'Silakan login terlebih dahulu.');
        }

        $method = PaymentMethod::where('user_id', $userId)->where('id', $id)->first();
        if (!$method) {
            return redirect('/payment-methods')->with('error', 'Metode pembayaran tidak ditemukan.');
        }

        $request->validate([
            'name'         => ['required', 'max:50'],
            'type'         => ['required', 'in:bank,e-wallet'],
            'logo'         => ['nullable', 'url', 'max:500'],
            'account_note' => ['nullable', 'max:100'],
        ], [
            'required' => ':attribute wajib diisi.',
            'max'      => ':attribute maksimal :max karakter.',
            'in'       => 'Pilih salah satu jenis.',
            'url'      => 'Link gambar harus diawali http:// atau https://.',
        ], [
            'name'         => 'Nama',
            'type'         => 'Jenis',
            'logo'         => 'Link gambar logo',
            'account_note' => 'Catatan akun',
        ]);

        $method->name         = $request->name;
        $method->type         = $request->type;
        $method->logo         = $request->logo;
        $method->account_note = $request->account_note;
        $method->save();

        return redirect('/payment-methods')->with('success', 'Metode pembayaran berhasil diperbarui.');
    }

    // ---------- HAPUS ----------
    public function destroy($id)
    {
        $userId = session('user_id');
        if (!$userId) {
            return redirect('/login')->with('error', 'Silakan login terlebih dahulu.');
        }

        $method = PaymentMethod::where('user_id', $userId)->where('id', $id)->first();
        if (!$method) {
            return redirect('/payment-methods')->with('error', 'Metode pembayaran tidak ditemukan.');
        }

        // Metode yang masih dipakai langganan atau riwayat pembayaran tidak boleh dihapus
        $usedBySubscriptions = Subscription::where('payment_method_id', $method->id)->count();
        $usedByPayments = Payment::where('payment_method_id', $method->id)->count();
        if ($usedBySubscriptions > 0 || $usedByPayments > 0) {
            return back()->with('error', 'Metode ini masih dipakai langganan atau riwayat pembayaran, tidak bisa dihapus.');
        }

        $method->delete();

        return redirect('/payment-methods')->with('success', 'Metode pembayaran berhasil dihapus.');
    }
}
