<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class User extends Model
{
    // Tabel: users (nama tabel dibaca otomatis dari nama model)

    // Cari data user berdasarkan email memakai parameter binding (?) agar aman dari SQL Injection
    public static function findByEmail($email)
    {
        $users = DB::select("SELECT * FROM users WHERE email = ? LIMIT 1", [$email]);

        return !empty($users) ? $users[0] : null;
    }
}
