<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\Subscription;

class AuthController extends Controller
{
    // Tampilkan form login
    public function showLogin()
    {
        // Jika sudah login (ada session user_id), langsung arahkan ke dashboard
        if (session('user_id')) {
            return redirect('/dashboard');
        }

        return view('auth.login');
    }

    // Proses login dengan session manual
    public function processLogin(Request $request)
    {
        // Validasi input form login
        $request->validate([
            'email' => 'required|email|max:255',
            'password' => 'required',
        ], [
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.max' => 'Alamat email terlalu panjang.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        // Cari data user di database memakai method Raw Query di Model User
        $user = User::findByEmail($request->email);

        // Jika user ditemukan dan password cocok dengan hash di database, simpan ke session
        if ($user && Hash::check($request->password, $user->password)) {
            session([
                'user_id' => $user->id,
                'user_name' => $user->name,
            ]);

            return redirect('/dashboard');
        }

        // Jika gagal, kembali ke halaman login beserta pesan error
        return back()
            ->with('error', 'Alamat email atau kata sandi salah!')
            ->withInput($request->only('email'));
    }

    // Tampilkan form registrasi
    public function showRegister()
    {
        // Jika sudah login, langsung arahkan ke dashboard
        if (session('user_id')) {
            return redirect('/dashboard');
        }

        return view('auth.register');
    }

    // Proses registrasi user baru
    public function processRegister(Request $request)
    {
        // Validasi input form registrasi
        $request->validate([
            'name' => 'required|min:3|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'required|min:8',
            'password_confirmation' => 'required',
        ], [
            'required' => ':attribute wajib diisi.',
            'name.min' => 'Nama minimal 3 karakter.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email ini sudah terdaftar.',
            'password.min' => 'Kata sandi minimal 8 karakter.',
        ], [
            'name' => 'Nama lengkap',
            'email' => 'Alamat email',
            'password' => 'Kata sandi',
            'password_confirmation' => 'Konfirmasi kata sandi',
        ]);

        // Cek kesesuaian kata sandi dan konfirmasi kata sandi
        if ($request->password !== $request->password_confirmation) {
            return back()->withErrors([
                'password_confirmation' => 'Konfirmasi kata sandi tidak cocok!',
            ])->withInput();
        }

        // Simpan data user baru ke database memakai Model Eloquent
        $user = new User();
        $user->name = $request->name;
        $user->email = $request->email;
        $user->password = Hash::make($request->password);
        $user->save();

        // Arahkan ke halaman login dengan pesan sukses
        return redirect('/login')->with('success', 'Registrasi berhasil! Silakan masuk dengan akun kamu.');
    }

    // Proses logout dengan menghapus session
    public function logout(Request $request)
    {
        // Hapus semua data session
        $request->session()->flush();

        return redirect('/login')->with('success', 'Anda telah berhasil keluar (logout).');
    }

    // Tampilkan form edit profil
    public function editProfile(Request $request)
    {
        $user = $this->sessionUser($request);
        if (!$user) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        return view('edit-profile', compact('user'));
    }

    // Proses update profil
    public function updateProfile(Request $request)
    {
        $user = $this->sessionUser($request);
        if (!$user) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        // Validasi input (email boleh sama dengan milik akun sendiri)
        $request->validate([
            'name' => 'required|min:3|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
        ], [
            'required' => ':attribute wajib diisi.',
            'name.min' => 'Nama minimal 3 karakter.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Alamat email sudah dipakai akun lain.',
        ], [
            'name' => 'Nama lengkap',
            'email' => 'Alamat email',
        ]);

        // Simpan perubahan profil ke database
        $user->name = $request->name;
        $user->email = $request->email;
        $user->save();

        // Perbarui nama yang disimpan di session
        $request->session()->put('user_name', $user->name);

        return redirect()->route('dashboard')->with('success', 'Profil berhasil diperbarui.');
    }

    // Proses ganti password
    public function updatePassword(Request $request)
    {
        $user = $this->sessionUser($request);
        if (!$user) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        // Validasi input form ganti password
        $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|min:8',
            'new_password_confirmation' => 'required',
        ], [
            'current_password.required' => 'Password lama wajib diisi.',
            'new_password.required' => 'Password baru wajib diisi.',
            'new_password.min' => 'Password baru minimal 8 karakter.',
            'new_password_confirmation.required' => 'Konfirmasi password baru wajib diisi.',
        ]);

        // Cek apakah password lama sesuai
        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors([
                'current_password' => 'Password lama tidak sesuai.',
            ]);
        }

        // Cek kesesuaian password baru dan konfirmasinya
        if ($request->new_password !== $request->new_password_confirmation) {
            return back()->withErrors([
                'new_password_confirmation' => 'Konfirmasi password baru tidak cocok.',
            ]);
        }

        // Simpan password baru dalam bentuk hash
        $user->password = Hash::make($request->new_password);
        $user->save();

        return redirect()->route('dashboard')->with('success', 'Password berhasil diperbarui.');
    }

    // Proses hapus akun
    public function destroyAccount(Request $request)
    {
        $user = $this->sessionUser($request);
        if (!$user) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        // Hapus langganan dulu (riwayat pembayarannya ikut terhapus), baru hapus akun karena kategori dan metode tidak boleh dihapus selama masih dipakai langganan
        Subscription::where('user_id', $user->id)->delete();
        $user->delete();

        // Akhiri session yang aktif
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login')->with('success', 'Akun berhasil dihapus.');
    }

    // Helper untuk mengambil user dari session
    private function sessionUser(Request $request): ?User
    {
        $userId = $request->session()->get('user_id');
        if (!$userId) {
            return null;
        }

        $user = User::find($userId);
        if (!$user) {
            $request->session()->invalidate();
            $request->session()->regenerateToken();
        }

        return $user;
    }
}
