<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaymentMethod extends Model
{
    // Menghubungkan Model ini ke tabel 'payment_methods' di database
    protected $table = 'payment_methods';
}
