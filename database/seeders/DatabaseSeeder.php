<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Payment;
use App\Models\PaymentMethod;
use App\Models\Subscription;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::create([
            'name' => 'Alvin Dwi Ardha',
            'email' => 'alvin@langganin.test',
            'password' => 'password123',
        ]);

        $entertainment = Category::create([
            'user_id' => $user->id,
            'name' => 'Entertainment',
        ]);

        $music = Category::create([
            'user_id' => $user->id,
            'name' => 'Music',
        ]);

        $bca = PaymentMethod::create([
            'user_id' => $user->id,
            'name' => 'BCA',
            'type' => 'bank',
            'account_note' => 'Rekening utama',
        ]);

        $gopay = PaymentMethod::create([
            'user_id' => $user->id,
            'name' => 'GoPay',
            'type' => 'e-wallet',
            'account_note' => 'E-wallet bulanan',
        ]);

        $netflix = Subscription::create([
            'user_id' => $user->id,
            'category_id' => $entertainment->id,
            'payment_method_id' => $bca->id,
            'name' => 'Netflix',
            'price' => 54000,
            'billing_cycle' => 'monthly',
            'start_date' => '2026-12-01',
            'next_due_date' => '2027-01-01',
            'status' => 'active',
            'notes' => 'Paket mobile',
        ]);

        $spotify = Subscription::create([
            'user_id' => $user->id,
            'category_id' => $music->id,
            'payment_method_id' => $gopay->id,
            'name' => 'Spotify',
            'price' => 549000,
            'billing_cycle' => 'yearly',
            'start_date' => '2026-01-15',
            'next_due_date' => '2027-01-15',
            'status' => 'active',
            'notes' => 'Paket tahunan',
        ]);

        Payment::create([
            'user_id' => $user->id,
            'subscription_id' => $netflix->id,
            'payment_method_id' => $bca->id,
            'amount' => 54000,
            'paid_at' => '2026-12-01',
            'notes' => 'Pembayaran awal',
        ]);

        Payment::create([
            'user_id' => $user->id,
            'subscription_id' => $spotify->id,
            'payment_method_id' => $gopay->id,
            'amount' => 549000,
            'paid_at' => '2026-01-15',
            'notes' => 'Pembayaran tahunan',
        ]);
    }
}
