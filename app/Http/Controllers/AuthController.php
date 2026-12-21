<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (session('user_id')) {
            return redirect('/dashboard');
        }

        return view('auth.login');
    }

    public function processLogin(Request $request)
    {
        $request->validate([
            'email'    => ['required', 'email', 'max:255'],
            'password' => ['required', 'string'],
        ], [
            'email.required'    => 'Alamat email wajib diisi.',
            'email.email'       => 'Format email tidak valid.',
            'email.max'         => 'Alamat email terlalu panjang.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        $user = User::where('email', $request->email)->first();

        $isValidPassword = false;
        if ($user) {
            if (Hash::check($request->password, $user->password)) {
                $isValidPassword = true;
            } elseif ($request->password === $user->password) {
                $isValidPassword = true;
            }
        }

        if ($user && $isValidPassword) {
            session([
                'user_id'   => $user->id,
                'user_name' => $user->name,
            ]);

            return redirect('/dashboard');
        }

        return back()
            ->with('error', 'Alamat email atau kata sandi salah!')
            ->withInput($request->only('email'));
    }

    public function showRegister()
    {
        if (session('user_id')) {
            return redirect('/dashboard');
        }

        return view('auth.register');
    }

    public function processRegister(Request $request)
    {
        $request->validate([
            'name'     => ['required', 'string', 'min:3', 'max:255', 'regex:/^[\pL\s\.\']+$/u'],
            'email'    => ['required', 'email:rfc,dns', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'regex:/[A-Za-z]/', 'regex:/[0-9]/', 'confirmed'],
        ], [
            'required'           => ':attribute wajib diisi.',
            'name.min'           => 'Nama minimal 3 karakter.',
            'name.regex'         => 'Nama hanya boleh berisi huruf, spasi, titik, dan apostrof.',
            'email.email'        => 'Format email tidak valid.',
            'email.unique'       => 'Email ini sudah terdaftar.',
            'password.min'       => 'Kata sandi minimal 8 karakter.',
            'password.regex'     => 'Kata sandi harus mengandung huruf dan angka.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
        ], [
            'name'     => 'Nama lengkap',
            'email'    => 'Alamat email',
            'password' => 'Kata sandi',
        ]);

        $user           = new User();
        $user->name     = $request->name;
        $user->email    = $request->email;
        $user->password = Hash::make($request->password);
        $user->save();

        return redirect('/login')->with('success', 'Registrasi berhasil! Silakan masuk dengan akun kamu.');
    }

    public function dashboard()
    {
        if (!session('user_id')) {
            return redirect('/login')->with('error', 'Akses ditolak! Silakan login terlebih dahulu.');
        }

        $user = User::find(session('user_id'));
        return view('dashboard', compact('user'));
    }

    public function logout(Request $request)
    {
        $request->session()->flush();
        return redirect('/login')->with('success', 'Anda telah berhasil keluar (logout).');
    }

    public function editProfile(Request $request)
    {
        $user = $this->sessionUser($request);
        if (!$user) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        return view('edit-profile', compact('user'));
    }

    public function updateProfile(Request $request)
    {
        $user = $this->sessionUser($request);
        if (!$user) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        $data = $request->validate([
            'name'  => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email,' . $user->id],
        ], [
            'email.unique' => 'Alamat email sudah dipakai akun lain.',
        ], [
            'name'  => 'nama lengkap',
            'email' => 'alamat email',
        ]);

        $user->name  = $data['name'];
        $user->email = $data['email'];
        $user->save();

        $request->session()->put('user_name', $user->name);

        return redirect()->route('dashboard')->with('success', 'Profil berhasil diperbarui.');
    }

    public function updatePassword(Request $request)
    {
        $user = $this->sessionUser($request);
        if (!$user) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        $request->validate([
            'current_password' => ['required'],
            'new_password'     => ['required', 'string', 'min:8', 'regex:/[A-Za-z]/', 'regex:/[0-9]/', 'confirmed'],
        ], [
            'current_password.required' => 'Password lama wajib diisi.',
            'new_password.required'     => 'Password baru wajib diisi.',
            'new_password.min'          => 'Password baru minimal 8 karakter.',
            'new_password.regex'        => 'Password baru harus mengandung huruf dan angka.',
            'new_password.confirmed'    => 'Konfirmasi password baru tidak cocok.',
        ]);

        $isCurrentValid = Hash::check($request->current_password, $user->password)
            || $request->current_password === $user->password;

        if (!$isCurrentValid) {
            return back()->withErrors([
                'current_password' => 'Password lama tidak sesuai.',
            ])->withInput();
        }

        $user->password = Hash::make($request->new_password);
        $user->save();

        return redirect()->route('dashboard')->with('success', 'Password berhasil diperbarui.');
    }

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

    public function destroyAccount(Request $request)
    {
        $user = $this->sessionUser($request);
        if (!$user) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        $user->delete();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login')->with('success', 'Akun berhasil dihapus.');
    }
}
