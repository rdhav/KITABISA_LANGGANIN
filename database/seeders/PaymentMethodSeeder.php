<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\PaymentMethod;
use App\Models\User;

class PaymentMethodSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::first();

        $methods = [
            [
                'name' => 'BCA',
                'type' => 'bank',
                'note' => 'Rekening utama **** 1234',
                'logo' => 'https://placehold.co/128x128/1A1C20/60A5FA?text=BCA',
            ],
            [
                'name' => 'Bank Jago',
                'type' => 'bank',
                'note' => 'Kantong Langganan **** 3344',
                'logo' => 'https://placehold.co/128x128/1A1C20/F5A623?text=JAGO',
            ],
            [
                'name' => 'GoPay',
                'type' => 'e-wallet',
                'note' => '0812-****-1001',
                'logo' => 'https://placehold.co/128x128/1A1C20/34D399?text=GOPAY',
            ],
            [
                'name' => 'OVO',
                'type' => 'e-wallet',
                'note' => '0812-****-1002',
                'logo' => 'https://placehold.co/128x128/1A1C20/A78BFA?text=OVO',
            ],
            [
                'name' => 'DANA',
                'type' => 'e-wallet',
                'note' => '0812-****-1003',
                'logo' => 'https://placehold.co/128x128/1A1C20/60A5FA?text=DANA',
            ],
        ];

        foreach ($methods as $data) {
            $method = new PaymentMethod();
            $method->user_id = $user->id;
            $method->name = $data['name'];
            $method->type = $data['type'];
            $method->logo = $data['logo'];
            $method->account_note = $data['note'];
            $method->save();
        }
    }
}
