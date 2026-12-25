<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // ---------- TAMPILKAN FORM LOGIN ----------
    public function showLogin()
    {
        // Jika sudah login (ada session user_id), langsung arahkan ke dashboard
        if (session('user_id')) {
            return redirect('/dashboard');
        }

        return view('auth.login');
    }

    // ---------- PROSES LOGIN (MANUAL SESSION) ----------
    public function processLogin(Request $request)
    {
        // 1. Validasi input form login
        $request->validate([
            'email' => 'required|email|max:255',
            'password' => 'required',
        ], [
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.max' => 'Alamat email terlalu panjang.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        // 2. Cari data user di database memakai method Raw Query di Model User
        $user = User::findByEmail($request->email);

        // 3. Cek apakah password cocok (mendukung password hash maupun akun lama biasa)
        $isValidPassword = false;
        if ($user) {
            if (Hash::check($request->password, $user->password)) {
                $isValidPassword = true;
            } elseif ($request->password === $user->password) {
                $isValidPassword = true;
            }
        }

        // 4. Jika user ditemukan DAN password cocok, simpan ke session
        if ($user && $isValidPassword) {
            session([
                'user_id' => $user->id,
                'user_name' => $user->name,
            ]);

            return redirect('/dashboard');
        }

        // 5. Jika gagal, kembalikan ke halaman login beserta pesan error
        return back()
            ->with('error', 'Alamat email atau kata sandi salah!')
            ->withInput($request->only('email'));
    }

    // ---------- TAMPILKAN FORM REGISTRASI ----------
    public function showRegister()
    {
        // Jika sudah login, langsung arahkan ke dashboard
        if (session('user_id')) {
            return redirect('/dashboard');
        }

        return view('auth.register');
    }

    // ---------- PROSES REGISTRASI (CREATE) ----------
    public function processRegister(Request $request)
    {
        // 1. Validasi input form registrasi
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

        // 2. Cek kesesuaian kata sandi dan konfirmasi kata sandi
        if ($request->password !== $request->password_confirmation) {
            return back()->withErrors([
                'password_confirmation' => 'Konfirmasi kata sandi tidak cocok!',
            ])->withInput();
        }

        // 3. Simpan data user baru ke database memakai Model Eloquent
        $user = new User();
        $user->name = $request->name;
        $user->email = $request->email;
        $user->password = Hash::make($request->password);
        $user->save();

        // 4. Arahkan ke halaman login dengan pesan sukses
        return redirect('/login')->with('success', 'Registrasi berhasil! Silakan masuk dengan akun kamu.');
    }

    // ---------- PROSES LOGOUT (HAPUS SESSION) ----------
    public function logout(Request $request)
    {
        // Hapus semua data session
        $request->session()->flush();

        return redirect('/login')->with('success', 'Anda telah berhasil keluar (logout).');
    }

    // ---------- TAMPILKAN FORM EDIT PROFIL ----------
    public function editProfile(Request $request)
    {
        $user = $this->sessionUser($request);
        if (!$user) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        return view('edit-profile', compact('user'));
    }

    // ---------- PROSES UPDATE PROFIL ----------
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

    // ---------- PROSES GANTI PASSWORD ----------
    public function updatePassword(Request $request)
    {
        $user = $this->sessionUser($request);
        if (!$user) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        // 1. Validasi input form ganti password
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

        // 2. Cek apakah password lama sesuai
        $isCurrentValid = Hash::check($request->current_password, $user->password)
            || $request->current_password === $user->password;

        if (!$isCurrentValid) {
            return back()->withErrors([
                'current_password' => 'Password lama tidak sesuai.',
            ]);
        }

        // 3. Cek kesesuaian password baru dan konfirmasinya
        if ($request->new_password !== $request->new_password_confirmation) {
            return back()->withErrors([
                'new_password_confirmation' => 'Konfirmasi password baru tidak cocok.',
            ]);
        }

        // 4. Simpan password baru dalam bentuk hash
        $user->password = Hash::make($request->new_password);
        $user->save();

        return redirect()->route('dashboard')->with('success', 'Password berhasil diperbarui.');
    }

    // ---------- PROSES HAPUS AKUN (DELETE) ----------
    public function destroyAccount(Request $request)
    {
        $user = $this->sessionUser($request);
        if (!$user) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        // Hapus akun (semua data milik akun ikut terhapus karena cascadeOnDelete)
        $user->delete();

        // Akhiri session yang aktif
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login')->with('success', 'Akun berhasil dihapus.');
    }

    // ---------- HELPER: AMBIL USER DARI SESSION ----------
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
