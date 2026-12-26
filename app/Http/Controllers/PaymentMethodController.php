<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\PaymentMethod;
use App\Models\Subscription;
use Illuminate\Http\Request;

class PaymentMethodController extends Controller
{
    // Tampilkan semua metode pembayaran
    public function index()
    {
        // Cek login session
        $userId = session('user_id');
        if (!$userId) {
            return redirect('/login')->with('error', 'Silakan login terlebih dahulu.');
        }

        // Ambil semua metode pembayaran milik user ini
        $methods = PaymentMethod::where('user_id', $userId)->orderBy('name')->get();

        return view('payment-methods.index', compact('methods'));
    }

    // Simpan metode pembayaran baru
    public function store(Request $request)
    {
        // Cek login session
        $userId = session('user_id');
        if (!$userId) {
            return redirect('/login')->with('error', 'Silakan login terlebih dahulu.');
        }

        // Validasi input
        $this->validatePaymentMethod($request);

        // Simpan ke database
        $method = new PaymentMethod();
        $method->user_id = $userId;
        $method->name = $request->name;
        $method->type = $request->type;
        $method->logo = $request->logo;
        $method->account_note = $request->account_note;
        $method->save();

        return redirect('/payment-methods')->with('success', 'Metode pembayaran berhasil ditambahkan.');
    }

    // Tampilkan form edit metode pembayaran
    public function edit($id)
    {
        // Cek login session
        $userId = session('user_id');
        if (!$userId) {
            return redirect('/login')->with('error', 'Silakan login terlebih dahulu.');
        }

        // Cari metode pembayaran milik user ini
        $method = PaymentMethod::where('user_id', $userId)->where('id', $id)->first();
        if (!$method) {
            return redirect('/payment-methods')->with('error', 'Metode pembayaran tidak ditemukan.');
        }

        // Ambil langganan yang memakai metode ini
        $subscriptions = Subscription::where('payment_method_id', $method->id)->get();

        return view('payment-methods.edit', compact('method', 'subscriptions'));
    }

    // Proses update metode pembayaran
    public function update(Request $request, $id)
    {
        // Cek login session
        $userId = session('user_id');
        if (!$userId) {
            return redirect('/login')->with('error', 'Silakan login terlebih dahulu.');
        }

        // Cari metode pembayaran milik user ini
        $method = PaymentMethod::where('user_id', $userId)->where('id', $id)->first();
        if (!$method) {
            return redirect('/payment-methods')->with('error', 'Metode pembayaran tidak ditemukan.');
        }

        // Validasi input
        $this->validatePaymentMethod($request);

        // Simpan perubahan
        $method->name = $request->name;
        $method->type = $request->type;
        $method->logo = $request->logo;
        $method->account_note = $request->account_note;
        $method->save();

        return redirect('/payment-methods')->with('success', 'Metode pembayaran berhasil diperbarui.');
    }

    // Hapus metode pembayaran
    public function destroy($id)
    {
        // Cek login session
        $userId = session('user_id');
        if (!$userId) {
            return redirect('/login')->with('error', 'Silakan login terlebih dahulu.');
        }

        // Cari metode pembayaran milik user ini
        $method = PaymentMethod::where('user_id', $userId)->where('id', $id)->first();
        if (!$method) {
            return redirect('/payment-methods')->with('error', 'Metode pembayaran tidak ditemukan.');
        }

        // Metode yang masih dipakai langganan atau pembayaran tidak boleh dihapus
        $usedBySubscriptions = Subscription::where('payment_method_id', $method->id)->count();
        $usedByPayments = Payment::where('payment_method_id', $method->id)->count();
        if ($usedBySubscriptions > 0 || $usedByPayments > 0) {
            return back()->with('error', 'Metode ini masih dipakai langganan atau riwayat pembayaran, tidak bisa dihapus.');
        }

        // Hapus metode pembayaran
        $method->delete();

        return redirect('/payment-methods')->with('success', 'Metode pembayaran berhasil dihapus.');
    }

    // Validasi form metode pembayaran, dipakai store() dan update()
    private function validatePaymentMethod(Request $request)
    {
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
    }
}
