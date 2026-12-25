<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Payment;
use App\Models\PaymentMethod;
use App\Models\Subscription;
use Illuminate\Http\Request;

class SubscriptionController extends Controller
{
    // ---------- TAMPILKAN DAFTAR LANGGANAN (READ) ----------
    public function index(Request $request)
    {
        // 1. Cek login session
        $userId = session('user_id');
        if (!$userId) {
            return redirect('/login')->with('error', 'Silakan login terlebih dahulu.');
        }

        // 2. Ambil semua kategori milik user untuk tombol filter
        $categories = Category::where('user_id', $userId)
            ->orderBy('name')
            ->get();

        // 3. Ambil langganan milik user (tambah filter jika ada di URL)
        $query = Subscription::where('user_id', $userId);

        $categoryId = $request->query('category');
        if ($categoryId) {
            $query = $query->where('category_id', $categoryId);
        }

        $keyword = $request->query('q');
        if ($keyword) {
            $query = $query->where('name', 'like', '%' . $keyword . '%');
        }

        $subscriptions = $query->orderBy('next_due_date')->get();

        // 4. Hitung total semua langganan dan jumlah per kategori
        $totalAll = Subscription::where('user_id', $userId)->count();
        foreach ($categories as $category) {
            $category->subscription_count = Subscription::where('category_id', $category->id)->count();
        }

        // 5. Pasangkan nama dan warna kategori ke tiap langganan
        foreach ($subscriptions as $subscription) {
            foreach ($categories as $category) {
                if ($category->id == $subscription->category_id) {
                    $subscription->category_name = $category->name;
                    $subscription->category_color = $category->color;
                }
            }
        }

        return view('subscriptions.index', compact(
            'subscriptions',
            'categories',
            'totalAll',
            'categoryId',
            'keyword'
        ));
    }

    // ---------- TAMPILKAN FORM TAMBAH ----------
    public function create()
    {
        // 1. Cek login session
        $userId = session('user_id');
        if (!$userId) {
            return redirect('/login')->with('error', 'Silakan login terlebih dahulu.');
        }

        // 2. Ambil kategori dan metode pembayaran milik user untuk dropdown
        $categories = Category::where('user_id', $userId)->orderBy('name')->get();
        $methods = PaymentMethod::where('user_id', $userId)->orderBy('name')->get();

        return view('subscriptions.create', compact('categories', 'methods'));
    }

    // ---------- SIMPAN LANGGANAN BARU (CREATE) ----------
    public function store(Request $request)
    {
        // 1. Cek login session
        $userId = session('user_id');
        if (!$userId) {
            return redirect('/login')->with('error', 'Silakan login terlebih dahulu.');
        }

        // 2. Validasi input
        $request->validate([
            'name' => 'required|max:100',
            'logo' => 'nullable|url|max:500',
            'category_id' => 'required',
            'payment_method_id' => 'required',
            'price' => 'required|integer|min:1',
            'billing_cycle' => 'required|in:bulanan,tahunan',
            'start_date' => 'required|date',
            'next_due_date' => 'required|date|after_or_equal:start_date',
            'status' => 'required|in:aktif,nonaktif',
        ], [
            'required' => ':attribute wajib diisi.',
            'max' => ':attribute maksimal :max karakter.',
            'url' => 'Link gambar harus diawali http:// atau https://.',
            'integer' => ':attribute harus berupa angka bulat.',
            'min' => ':attribute minimal :min.',
            'in' => 'Pilihan :attribute tidak valid.',
            'date' => 'Format tanggal :attribute tidak valid.',
            'after_or_equal' => 'Jatuh tempo tidak boleh sebelum tanggal mulai.',
        ], [
            'name' => 'Nama layanan',
            'logo' => 'Link gambar logo',
            'category_id' => 'Kategori',
            'payment_method_id' => 'Metode pembayaran',
            'price' => 'Harga',
            'billing_cycle' => 'Siklus tagihan',
            'start_date' => 'Tanggal mulai',
            'next_due_date' => 'Jatuh tempo berikutnya',
            'status' => 'Status',
        ]);

        // 3. Pastikan kategori dan metode pembayaran milik user ini
        $category = Category::where('user_id', $userId)
            ->where('id', $request->category_id)
            ->first();
        if (!$category) {
            return back()->withErrors(['category_id' => 'Kategori tidak valid.'])->withInput();
        }

        $method = PaymentMethod::where('user_id', $userId)
            ->where('id', $request->payment_method_id)
            ->first();
        if (!$method) {
            return back()->withErrors(['payment_method_id' => 'Metode pembayaran tidak valid.'])->withInput();
        }

        // 4. Simpan data langganan baru
        $subscription = new Subscription();
        $subscription->user_id = $userId;
        $subscription->category_id = $category->id;
        $subscription->payment_method_id = $method->id;
        $subscription->name = $request->name;
        $subscription->logo = $request->logo;
        $subscription->price = $request->price;
        $subscription->billing_cycle = $request->billing_cycle;
        $subscription->start_date = $request->start_date;
        $subscription->next_due_date = $request->next_due_date;
        $subscription->status = $request->status;
        $subscription->save();

        return redirect('/subscriptions')->with('success', 'Langganan berhasil ditambahkan.');
    }

    // ---------- TAMPILKAN FORM EDIT ----------
    public function edit($id)
    {
        // 1. Cek login session
        $userId = session('user_id');
        if (!$userId) {
            return redirect('/login')->with('error', 'Silakan login terlebih dahulu.');
        }

        // 2. Cari langganan milik user ini
        $subscription = Subscription::where('user_id', $userId)
            ->where('id', $id)
            ->first();

        if (!$subscription) {
            return redirect('/subscriptions')->with('error', 'Langganan tidak ditemukan.');
        }

        // 3. Ambil kategori, metode pembayaran, dan 3 pembayaran terakhir
        $categories = Category::where('user_id', $userId)->orderBy('name')->get();
        $methods = PaymentMethod::where('user_id', $userId)->orderBy('name')->get();
        $payments = Payment::where('subscription_id', $subscription->id)
            ->orderBy('paid_at', 'desc')
            ->take(3)
            ->get();

        return view('subscriptions.edit', compact('subscription', 'categories', 'methods', 'payments'));
    }

    // ---------- PROSES UPDATE LANGGANAN ----------
    public function update(Request $request, $id)
    {
        // 1. Cek login session
        $userId = session('user_id');
        if (!$userId) {
            return redirect('/login')->with('error', 'Silakan login terlebih dahulu.');
        }

        // 2. Cari langganan milik user ini
        $subscription = Subscription::where('user_id', $userId)
            ->where('id', $id)
            ->first();

        if (!$subscription) {
            return redirect('/subscriptions')->with('error', 'Langganan tidak ditemukan.');
        }

        // 3. Validasi input
        $request->validate([
            'name' => 'required|max:100',
            'logo' => 'nullable|url|max:500',
            'category_id' => 'required',
            'payment_method_id' => 'required',
            'price' => 'required|integer|min:1',
            'billing_cycle' => 'required|in:bulanan,tahunan',
            'start_date' => 'required|date',
            'next_due_date' => 'required|date|after_or_equal:start_date',
            'status' => 'required|in:aktif,nonaktif',
        ], [
            'required' => ':attribute wajib diisi.',
            'max' => ':attribute maksimal :max karakter.',
            'url' => 'Link gambar harus diawali http:// atau https://.',
            'integer' => ':attribute harus berupa angka bulat.',
            'min' => ':attribute minimal :min.',
            'in' => 'Pilihan :attribute tidak valid.',
            'date' => 'Format tanggal :attribute tidak valid.',
            'after_or_equal' => 'Jatuh tempo tidak boleh sebelum tanggal mulai.',
        ], [
            'name' => 'Nama layanan',
            'logo' => 'Link gambar logo',
            'category_id' => 'Kategori',
            'payment_method_id' => 'Metode pembayaran',
            'price' => 'Harga',
            'billing_cycle' => 'Siklus tagihan',
            'start_date' => 'Tanggal mulai',
            'next_due_date' => 'Jatuh tempo berikutnya',
            'status' => 'Status',
        ]);

        // 4. Pastikan kategori dan metode pembayaran milik user ini
        $category = Category::where('user_id', $userId)
            ->where('id', $request->category_id)
            ->first();
        if (!$category) {
            return back()->withErrors(['category_id' => 'Kategori tidak valid.'])->withInput();
        }

        $method = PaymentMethod::where('user_id', $userId)
            ->where('id', $request->payment_method_id)
            ->first();
        if (!$method) {
            return back()->withErrors(['payment_method_id' => 'Metode pembayaran tidak valid.'])->withInput();
        }

        // 5. Simpan perubahan
        $subscription->category_id = $category->id;
        $subscription->payment_method_id = $method->id;
        $subscription->name = $request->name;
        $subscription->logo = $request->logo;
        $subscription->price = $request->price;
        $subscription->billing_cycle = $request->billing_cycle;
        $subscription->start_date = $request->start_date;
        $subscription->next_due_date = $request->next_due_date;
        $subscription->status = $request->status;
        $subscription->save();

        return redirect('/subscriptions')->with('success', 'Langganan berhasil diperbarui.');
    }

    // ---------- HAPUS LANGGANAN (DELETE) ----------
    public function destroy($id)
    {
        // 1. Cek login session
        $userId = session('user_id');
        if (!$userId) {
            return redirect('/login')->with('error', 'Silakan login terlebih dahulu.');
        }

        // 2. Cari langganan milik user ini
        $subscription = Subscription::where('user_id', $userId)
            ->where('id', $id)
            ->first();

        if (!$subscription) {
            return redirect('/subscriptions')->with('error', 'Langganan tidak ditemukan.');
        }

        // 3. Hapus langganan (riwayat pembayarannya ikut terhapus otomatis karena cascadeOnDelete)
        $subscription->delete();

        return redirect('/subscriptions')->with('success', 'Langganan berhasil dihapus.');
    }
}
