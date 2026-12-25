<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Payment;
use App\Models\Subscription;
use App\Models\User;

class PaymentSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::first();
        $subscriptions = Subscription::where('user_id', $user->id)->orderBy('id')->get();

        $dates = [
            '2026-07-10',
            '2026-08-05',
            '2026-09-14',
            '2026-10-02',
            '2026-10-19',
            '2026-11-05',
            '2026-11-28',
            '2026-12-01',
            '2026-12-08',
            '2026-12-20',
        ];

        $index = 0;
        foreach ($subscriptions as $subscription) {
            if ($index >= 10) {
                break;
            }

            $payment = new Payment();
            $payment->user_id = $user->id;
            $payment->subscription_id = $subscription->id;
            $payment->payment_method_id = $subscription->payment_method_id;
            $payment->amount = $subscription->price;
            $payment->paid_at = $dates[$index];
            $payment->notes = 'Pembayaran rutin ' . $subscription->name;
            $payment->save();

            $index++;
        }
    }
}
