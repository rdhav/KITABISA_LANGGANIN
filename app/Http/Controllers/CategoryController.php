<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Subscription;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    // ---------- HALAMAN KATEGORI ----------
    public function index()
    {
        // 1. Cek login
        $userId = session('user_id');
        if (!$userId) {
            return redirect('/login')->with('error', 'Silakan login terlebih dahulu.');
        }

        // 2. Ambil kategori milik user yang login
        $categories = Category::where('user_id', $userId)->orderBy('name')->get();

        // 3. Untuk tiap kategori: ambil langganannya, hitung jumlah dan total biaya per bulan
        foreach ($categories as $category) {
            $subscriptions = Subscription::where('category_id', $category->id)->get();

            $total = 0;
            foreach ($subscriptions as $s) {
                if ($s->status == 'aktif') {
                    if ($s->billing_cycle == 'tahunan') {
                        $total = $total + ($s->price / 12);   // tagihan tahunan dibagi 12
                    } else {
                        $total = $total + $s->price;
                    }
                }
            }

            $category->subscription_list  = $subscriptions;
            $category->subscription_count = count($subscriptions);
            $category->monthly_total    = $total;
        }

        // 4. Pilihan warna untuk form
        $colors = ['#F87171', '#60A5FA', '#F5A623', '#34D399', '#A78BFA'];

        return view('categories.index', compact('categories', 'colors'));
    }

    // ---------- TAMBAH ----------
    public function store(Request $request)
    {
        // 1. Cek login
        $userId = session('user_id');
        if (!$userId) {
            return redirect('/login')->with('error', 'Silakan login terlebih dahulu.');
        }

        // 2. Validasi input
        $request->validate([
            'name'  => ['required', 'max:50'],
            'color' => ['required', 'in:#F87171,#60A5FA,#F5A623,#34D399,#A78BFA'],
        ], [
            'required' => ':attribute wajib diisi.',
            'max'      => ':attribute maksimal :max karakter.',
            'in'       => 'Pilih salah satu warna.',
        ], [
            'name'  => 'Nama kategori',
            'color' => 'Warna',
        ]);

        // 3. Cek nama kategori belum dipakai user ini
        $exists = Category::where('user_id', $userId)->where('name', $request->name)->first();
        if ($exists) {
            return back()->withErrors(['name' => 'Nama kategori sudah ada.'])->withInput();
        }

        // 4. Simpan
        $category          = new Category();
        $category->user_id = $userId;
        $category->name    = $request->name;
        $category->color   = $request->color;
        $category->save();

        return redirect('/categories')->with('success', 'Kategori berhasil ditambahkan.');
    }

    // ---------- EDIT ----------
    public function edit($id)
    {
        $userId = session('user_id');
        if (!$userId) {
            return redirect('/login')->with('error', 'Silakan login terlebih dahulu.');
        }

        // where user_id: kategori milik orang lain tidak akan ditemukan
        $category = Category::where('user_id', $userId)->where('id', $id)->first();
        if (!$category) {
            return redirect('/categories')->with('error', 'Kategori tidak ditemukan.');
        }

        // Langganan di kategori ini (untuk pratinjau dan daftar)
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

    // ---------- UPDATE ----------
    public function update(Request $request, $id)
    {
        $userId = session('user_id');
        if (!$userId) {
            return redirect('/login')->with('error', 'Silakan login terlebih dahulu.');
        }

        $category = Category::where('user_id', $userId)->where('id', $id)->first();
        if (!$category) {
            return redirect('/categories')->with('error', 'Kategori tidak ditemukan.');
        }

        $request->validate([
            'name'  => ['required', 'max:50'],
            'color' => ['required', 'in:#F87171,#60A5FA,#F5A623,#34D399,#A78BFA'],
        ], [
            'required' => ':attribute wajib diisi.',
            'max'      => ':attribute maksimal :max karakter.',
            'in'       => 'Pilih salah satu warna.',
        ], [
            'name'  => 'Nama kategori',
            'color' => 'Warna',
        ]);

        // Cek nama kembar, tapi abaikan kategori yang sedang diedit
        $exists = Category::where('user_id', $userId)
            ->where('name', $request->name)
            ->where('id', '!=', $category->id)
            ->first();
        if ($exists) {
            return back()->withErrors(['name' => 'Nama kategori sudah ada.'])->withInput();
        }

        $category->name  = $request->name;
        $category->color = $request->color;
        $category->save();

        return redirect('/categories')->with('success', 'Kategori berhasil diperbarui.');
    }

    // ---------- HAPUS ----------
    public function destroy($id)
    {
        $userId = session('user_id');
        if (!$userId) {
            return redirect('/login')->with('error', 'Silakan login terlebih dahulu.');
        }

        $category = Category::where('user_id', $userId)->where('id', $id)->first();
        if (!$category) {
            return redirect('/categories')->with('error', 'Kategori tidak ditemukan.');
        }

        // Kategori yang masih dipakai langganan tidak boleh dihapus
        $used = Subscription::where('category_id', $category->id)->count();
        if ($used > 0) {
            return back()->with('error', 'Kategori masih dipakai langganan, tidak bisa dihapus.');
        }

        $category->delete();

        return redirect('/categories')->with('success', 'Kategori berhasil dihapus.');
    }
}
