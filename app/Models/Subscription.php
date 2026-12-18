<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Subscription extends Model
{
    protected $fillable = [
        'user_id',
        'category_id',
        'payment_method_id',
        'name',
        'price',
        'billing_cycle',
        'start_date',
        'next_due_date',
        'status',
        'notes',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'start_date' => 'date',
        'next_due_date' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function paymentMethod()
    {
        return $this->belongsTo(PaymentMethod::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    // Harga per bulan: tagihan tahunan dibagi 12
    public function getMonthlyCostAttribute(): float
    {
        $cost = $this->billing_cycle === 'yearly' ? $this->price / 12 : $this->price;
        return round((float) $cost, 2);
    }
}
