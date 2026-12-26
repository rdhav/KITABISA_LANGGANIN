<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Payment;
use App\Models\PaymentMethod;
use App\Models\Subscription;
use Illuminate\Http\Request;

class SubscriptionController extends Controller
{
    // Tampilkan daftar langganan
    public function index(Request $request)
    {
        // Cek login session
        $userId = session('user_id');
        if (!$userId) {
            return redirect('/login')->with('error', 'Silakan login terlebih dahulu.');
        }

        // Ambil semua kategori milik user untuk pill filter
        $categories = Category::where('user_id', $userId)->orderBy('name')->get();

        // Ambil langganan milik user (filter dipasang hanya jika ada di URL)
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

        // Hitung total semua langganan dan jumlah per kategori (untuk angka di pill)
        $totalAll = Subscription::where('user_id', $userId)->count();

        $categoryById = []; // Array dengan kunci id kategori supaya mudah dicari
        foreach ($categories as $category) {
            $category->subscription_count = Subscription::where('category_id', $category->id)->count();
            $categoryById[$category->id] = $category;
        }

        // Tempel nama dan warna kategori ke tiap langganan
        foreach ($subscriptions as $subscription) {
            $category = $categoryById[$subscription->category_id];

            $subscription->category_name = $category->name;
            $subscription->category_color = $category->color;
        }

        return view('subscriptions.index', compact('subscriptions', 'categories', 'totalAll', 'categoryId', 'keyword'));
    }

    // Tampilkan form tambah langganan
    public function create()
    {
        // Cek login session
        $userId = session('user_id');
        if (!$userId) {
            return redirect('/login')->with('error', 'Silakan login terlebih dahulu.');
        }

        // Ambil kategori dan metode pembayaran milik user untuk dropdown
        $categories = Category::where('user_id', $userId)->orderBy('name')->get();
        $methods = PaymentMethod::where('user_id', $userId)->orderBy('name')->get();

        return view('subscriptions.create', compact('categories', 'methods'));
    }

    // Simpan langganan baru
    public function store(Request $request)
    {
        // Cek login session
        $userId = session('user_id');
        if (!$userId) {
            return redirect('/login')->with('error', 'Silakan login terlebih dahulu.');
        }

        // Validasi input
        $this->validateSubscription($request);

        // Pastikan kategori dan metode pembayaran milik user ini
        $errors = $this->checkOwnership($request, $userId);
        if (count($errors) > 0) {
            return back()->withErrors($errors)->withInput();
        }

        // Simpan data langganan baru
        $subscription = new Subscription();
        $subscription->user_id = $userId;
        $this->fillSubscription($subscription, $request);
        $subscription->save();

        return redirect('/subscriptions')->with('success', 'Langganan berhasil ditambahkan.');
    }

    // Tampilkan form edit langganan
    public function edit($id)
    {
        // Cek login session
        $userId = session('user_id');
        if (!$userId) {
            return redirect('/login')->with('error', 'Silakan login terlebih dahulu.');
        }

        // Cari langganan milik user ini
        $subscription = Subscription::where('user_id', $userId)->where('id', $id)->first();
        if (!$subscription) {
            return redirect('/subscriptions')->with('error', 'Langganan tidak ditemukan.');
        }

        // Ambil kategori, metode pembayaran, dan 3 pembayaran terakhir
        $categories = Category::where('user_id', $userId)->orderBy('name')->get();
        $methods = PaymentMethod::where('user_id', $userId)->orderBy('name')->get();
        $payments = Payment::where('subscription_id', $subscription->id)
            ->orderBy('paid_at', 'desc')
            ->take(3)
            ->get();

        return view('subscriptions.edit', compact('subscription', 'categories', 'methods', 'payments'));
    }

    // Proses update langganan
    public function update(Request $request, $id)
    {
        // Cek login session
        $userId = session('user_id');
        if (!$userId) {
            return redirect('/login')->with('error', 'Silakan login terlebih dahulu.');
        }

        // Cari langganan milik user ini
        $subscription = Subscription::where('user_id', $userId)->where('id', $id)->first();
        if (!$subscription) {
            return redirect('/subscriptions')->with('error', 'Langganan tidak ditemukan.');
        }

        // Validasi input
        $this->validateSubscription($request);

        // Pastikan kategori dan metode pembayaran milik user ini
        $errors = $this->checkOwnership($request, $userId);
        if (count($errors) > 0) {
            return back()->withErrors($errors)->withInput();
        }

        // Simpan perubahan
        $this->fillSubscription($subscription, $request);
        $subscription->save();

        return redirect('/subscriptions')->with('success', 'Langganan berhasil diperbarui.');
    }

    // Hapus langganan
    public function destroy($id)
    {
        // Cek login session
        $userId = session('user_id');
        if (!$userId) {
            return redirect('/login')->with('error', 'Silakan login terlebih dahulu.');
        }

        // Cari langganan milik user ini
        $subscription = Subscription::where('user_id', $userId)->where('id', $id)->first();
        if (!$subscription) {
            return redirect('/subscriptions')->with('error', 'Langganan tidak ditemukan.');
        }

        // Hapus langganan (riwayat pembayarannya ikut terhapus karena cascadeOnDelete)
        $subscription->delete();

        return redirect('/subscriptions')->with('success', 'Langganan berhasil dihapus.');
    }

    // Validasi form langganan, dipakai store() dan update()
    private function validateSubscription(Request $request)
    {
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
    }

    // Pastikan kategori dan metode pembayaran yang dipilih milik user ini, hasilnya daftar pesan error (kosong jika semuanya benar)
    private function checkOwnership(Request $request, $userId)
    {
        $errors = [];

        $category = Category::where('user_id', $userId)->where('id', $request->category_id)->first();
        if (!$category) {
            $errors['category_id'] = 'Kategori tidak valid.';
        }

        $method = PaymentMethod::where('user_id', $userId)->where('id', $request->payment_method_id)->first();
        if (!$method) {
            $errors['payment_method_id'] = 'Metode pembayaran tidak valid.';
        }

        return $errors;
    }

    // Isi data langganan dari form, dipakai store() dan update()
    private function fillSubscription($subscription, Request $request)
    {
        $subscription->category_id = $request->category_id;
        $subscription->payment_method_id = $request->payment_method_id;
        $subscription->name = $request->name;
        $subscription->logo = $request->logo;
        $subscription->price = $request->price;
        $subscription->billing_cycle = $request->billing_cycle;
        $subscription->start_date = $request->start_date;
        $subscription->next_due_date = $request->next_due_date;
        $subscription->status = $request->status;
    }
}
