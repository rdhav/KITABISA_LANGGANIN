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
        $this->call([
            CategorySeeder::class,
            PaymentMethodSeeder::class,
            SubscriptionSeeder::class,
            PaymentSeeder::class,
        ]);
    }
}
