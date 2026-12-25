<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class User extends Model
{
    // Nama tabel di database
    protected $table = 'users';

    /**
     * Method Raw Query di dalam Model:
     * Mencari data user berdasarkan email menggunakan parameter binding (?)
     * agar aman dari SQL Injection.
     */
    public static function findByEmail($email)
    {
        $users = DB::select("SELECT * FROM users WHERE email = ? LIMIT 1", [$email]);

        return !empty($users) ? $users[0] : null;
    }
}
