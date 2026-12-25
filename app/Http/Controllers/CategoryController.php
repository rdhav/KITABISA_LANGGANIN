<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Subscription;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    // ---------- TAMPILKAN SEMUA KATEGORI (READ) ----------
    public function index()
    {
        // 1. Cek login session
        $userId = session('user_id');
        if (!$userId) {
            return redirect('/login')->with('error', 'Silakan login terlebih dahulu.');
        }

        // 2. Ambil semua kategori milik user yang sedang login
        $categories = Category::where('user_id', $userId)
            ->orderBy('name')
            ->get();

        // 3. Untuk tiap kategori, ambil langganannya & hitung total biaya per bulan
        foreach ($categories as $category) {
            $subscriptions = Subscription::where('category_id', $category->id)->get();

            $total = 0;
            foreach ($subscriptions as $s) {
                if ($s->status == 'aktif') {
                    if ($s->billing_cycle == 'tahunan') {
                        $total = $total + ($s->price / 12);
                    } else {
                        $total = $total + $s->price;
                    }
                }
            }

            $category->subscription_list = $subscriptions;
            $category->subscription_count = count($subscriptions);
            $category->monthly_total = $total;
        }

        // 4. Pilihan warna yang tersedia pada form
        $colors = ['#F87171', '#60A5FA', '#F5A623', '#34D399', '#A78BFA'];

        return view('categories.index', compact('categories', 'colors'));
    }

    // ---------- SIMPAN KATEGORI BARU (CREATE) ----------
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
            'color' => 'required|in:#F87171,#60A5FA,#F5A623,#34D399,#A78BFA',
        ], [
            'required' => ':attribute wajib diisi.',
            'max' => ':attribute maksimal :max karakter.',
            'in' => 'Pilih salah satu warna.',
        ], [
            'name' => 'Nama kategori',
            'color' => 'Warna',
        ]);

        // 3. Pastikan nama kategori belum dipakai user ini
        $exists = Category::where('user_id', $userId)
            ->where('name', $request->name)
            ->first();

        if ($exists) {
            return back()->withErrors(['name' => 'Nama kategori sudah ada.'])->withInput();
        }

        // 4. Simpan ke database
        $category = new Category();
        $category->user_id = $userId;
        $category->name = $request->name;
        $category->color = $request->color;
        $category->save();

        return redirect('/categories')->with('success', 'Kategori berhasil ditambahkan.');
    }

    // ---------- TAMPILKAN FORM EDIT ----------
    public function edit($id)
    {
        // 1. Cek login session
        $userId = session('user_id');
        if (!$userId) {
            return redirect('/login')->with('error', 'Silakan login terlebih dahulu.');
        }

        // 2. Cari kategori milik user ini (kategori milik orang lain tidak akan ditemukan)
        $category = Category::where('user_id', $userId)
            ->where('id', $id)
            ->first();

        if (!$category) {
            return redirect('/categories')->with('error', 'Kategori tidak ditemukan.');
        }

        // 3. Ambil langganan di kategori ini dan hitung total biaya per bulan
        $subscriptions = Subscription::where('category_id', $category->id)->get();

        $total = 0;
        foreach ($subscriptions as $s) {
            if ($s->status == 'aktif') {
                if ($s->billing_cycle == 'tahunan') {
                    $total = $total + ($s->price / 12);
                } else {
                    $total = $total + $s->price;
                }
            }
        }

        $colors = ['#F87171', '#60A5FA', '#F5A623', '#34D399', '#A78BFA'];

        return view('categories.edit', compact('category', 'subscriptions', 'total', 'colors'));
    }

    // ---------- PROSES UPDATE KATEGORI ----------
    public function update(Request $request, $id)
    {
        // 1. Cek login session
        $userId = session('user_id');
        if (!$userId) {
            return redirect('/login')->with('error', 'Silakan login terlebih dahulu.');
        }

        // 2. Cari kategori milik user ini
        $category = Category::where('user_id', $userId)
            ->where('id', $id)
            ->first();

        if (!$category) {
            return redirect('/categories')->with('error', 'Kategori tidak ditemukan.');
        }

        // 3. Validasi input
        $request->validate([
            'name' => 'required|max:50',
            'color' => 'required|in:#F87171,#60A5FA,#F5A623,#34D399,#A78BFA',
        ], [
            'required' => ':attribute wajib diisi.',
            'max' => ':attribute maksimal :max karakter.',
            'in' => 'Pilih salah satu warna.',
        ], [
            'name' => 'Nama kategori',
            'color' => 'Warna',
        ]);

        // 4. Cek nama kembar, abaikan kategori yang sedang diedit
        $exists = Category::where('user_id', $userId)
            ->where('name', $request->name)
            ->where('id', '!=', $category->id)
            ->first();

        if ($exists) {
            return back()->withErrors(['name' => 'Nama kategori sudah ada.'])->withInput();
        }

        // 5. Simpan perubahan
        $category->name = $request->name;
        $category->color = $request->color;
        $category->save();

        return redirect('/categories')->with('success', 'Kategori berhasil diperbarui.');
    }

    // ---------- HAPUS KATEGORI (DELETE) ----------
    public function destroy($id)
    {
        // 1. Cek login session
        $userId = session('user_id');
        if (!$userId) {
            return redirect('/login')->with('error', 'Silakan login terlebih dahulu.');
        }

        // 2. Cari kategori milik user ini
        $category = Category::where('user_id', $userId)
            ->where('id', $id)
            ->first();

        if (!$category) {
            return redirect('/categories')->with('error', 'Kategori tidak ditemukan.');
        }

        // 3. Kategori yang masih dipakai langganan tidak boleh dihapus
        $used = Subscription::where('category_id', $category->id)->count();
        if ($used > 0) {
            return back()->with('error', 'Kategori masih dipakai langganan, tidak bisa dihapus.');
        }

        // 4. Hapus kategori
        $category->delete();

        return redirect('/categories')->with('success', 'Kategori berhasil dihapus.');
    }
}
