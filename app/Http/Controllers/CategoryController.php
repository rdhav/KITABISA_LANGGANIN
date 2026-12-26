<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Subscription;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    // Pilihan warna kategori (dipakai di form dan di validasi)
    private $colors = ['#F87171', '#60A5FA', '#F5A623', '#34D399', '#A78BFA'];

    // Tampilkan semua kategori
    public function index()
    {
        // Cek login session
        $userId = session('user_id');
        if (!$userId) {
            return redirect('/login')->with('error', 'Silakan login terlebih dahulu.');
        }

        // Ambil semua kategori milik user yang sedang login
        $categories = Category::where('user_id', $userId)->orderBy('name')->get();

        // Untuk tiap kategori, ambil langganannya dan hitung total biaya per bulan
        foreach ($categories as $category) {
            $subscriptions = Subscription::where('category_id', $category->id)->get();

            $category->subscription_list  = $subscriptions;
            $category->subscription_count = count($subscriptions);
            $category->monthly_total      = $this->monthlyTotal($subscriptions);
        }

        $colors = $this->colors;

        return view('categories.index', compact('categories', 'colors'));
    }

    // Simpan kategori baru
    public function store(Request $request)
    {
        // Cek login session
        $userId = session('user_id');
        if (!$userId) {
            return redirect('/login')->with('error', 'Silakan login terlebih dahulu.');
        }

        // Validasi input
        $this->validateCategory($request);

        // Pastikan nama kategori belum dipakai user ini
        $exists = Category::where('user_id', $userId)->where('name', $request->name)->first();
        if ($exists) {
            return back()->withErrors(['name' => 'Nama kategori sudah ada.'])->withInput();
        }

        // Simpan ke database
        $category = new Category();
        $category->user_id = $userId;
        $category->name = $request->name;
        $category->color = $request->color;
        $category->save();

        return redirect('/categories')->with('success', 'Kategori berhasil ditambahkan.');
    }

    // Tampilkan form edit kategori
    public function edit($id)
    {
        // Cek login session
        $userId = session('user_id');
        if (!$userId) {
            return redirect('/login')->with('error', 'Silakan login terlebih dahulu.');
        }

        // Cari kategori milik user ini (milik orang lain tidak akan ditemukan)
        $category = Category::where('user_id', $userId)->where('id', $id)->first();
        if (!$category) {
            return redirect('/categories')->with('error', 'Kategori tidak ditemukan.');
        }

        // Ambil langganan di kategori ini dan hitung total biaya per bulan
        $subscriptions = Subscription::where('category_id', $category->id)->get();
        $total = $this->monthlyTotal($subscriptions);
        $colors = $this->colors;

        return view('categories.edit', compact('category', 'subscriptions', 'total', 'colors'));
    }

    // Proses update kategori
    public function update(Request $request, $id)
    {
        // Cek login session
        $userId = session('user_id');
        if (!$userId) {
            return redirect('/login')->with('error', 'Silakan login terlebih dahulu.');
        }

        // Cari kategori milik user ini
        $category = Category::where('user_id', $userId)->where('id', $id)->first();
        if (!$category) {
            return redirect('/categories')->with('error', 'Kategori tidak ditemukan.');
        }

        // Validasi input
        $this->validateCategory($request);

        // Cek nama kembar, abaikan kategori yang sedang diedit
        $exists = Category::where('user_id', $userId)
            ->where('name', $request->name)
            ->where('id', '!=', $category->id)
            ->first();
        if ($exists) {
            return back()->withErrors(['name' => 'Nama kategori sudah ada.'])->withInput();
        }

        // Simpan perubahan
        $category->name = $request->name;
        $category->color = $request->color;
        $category->save();

        return redirect('/categories')->with('success', 'Kategori berhasil diperbarui.');
    }

    // Hapus kategori
    public function destroy($id)
    {
        // Cek login session
        $userId = session('user_id');
        if (!$userId) {
            return redirect('/login')->with('error', 'Silakan login terlebih dahulu.');
        }

        // Cari kategori milik user ini
        $category = Category::where('user_id', $userId)->where('id', $id)->first();
        if (!$category) {
            return redirect('/categories')->with('error', 'Kategori tidak ditemukan.');
        }

        // Kategori yang masih dipakai langganan tidak boleh dihapus
        $used = Subscription::where('category_id', $category->id)->count();
        if ($used > 0) {
            return back()->with('error', 'Kategori masih dipakai langganan, tidak bisa dihapus.');
        }

        // Hapus kategori
        $category->delete();

        return redirect('/categories')->with('success', 'Kategori berhasil dihapus.');
    }

    // Validasi form kategori, dipakai store() dan update()
    private function validateCategory(Request $request)
    {
        $request->validate([
            'name' => 'required|max:50',
            'color' => 'required|in:' . implode(',', $this->colors),
        ], [
            'required' => ':attribute wajib diisi.',
            'max' => ':attribute maksimal :max karakter.',
            'in' => 'Pilih salah satu warna.',
        ], [
            'name' => 'Nama kategori',
            'color' => 'Warna',
        ]);
    }

    // Total biaya per bulan dari langganan aktif
    private function monthlyTotal($subscriptions)
    {
        $total = 0;
        foreach ($subscriptions as $s) {
            if ($s->status == 'aktif') {
                $total = $total + $s->monthlyCost();
            }
        }

        return $total;
    }
}
