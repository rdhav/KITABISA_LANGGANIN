<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Subscription;
use App\Models\Category;
use App\Models\PaymentMethod;
use App\Models\User;

class SubscriptionSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::first();
        $categories = Category::where('user_id', $user->id)->orderBy('id')->get();
        $methods = PaymentMethod::where('user_id', $user->id)->orderBy('id')->get();

        $subscriptions = [
            [
                'name' => 'Netflix Standard',
                'price' => 120000,
                'cycle' => 'bulanan',
                'start' => '2026-01-10',
                'due' => '2026-12-28',
                'status' => 'aktif',
                'logo' => 'https://cdn.simpleicons.org/netflix/E50914',
            ],
            [
                'name' => 'Spotify Premium',
                'price' => 54990,
                'cycle' => 'bulanan',
                'start' => '2026-02-05',
                'due' => '2026-12-26',
                'status' => 'aktif',
                'logo' => 'https://cdn.simpleicons.org/spotify/1DB954',
            ],
            [
                'name' => 'ChatGPT Plus',
                'price' => 315000,
                'cycle' => 'bulanan',
                'start' => '2026-05-15',
                'due' => '2026-12-30',
                'status' => 'aktif',
                'logo' => 'https://cdn.simpleicons.org/openai/10A37F',
            ],
            [
                'name' => 'Google One 200GB',
                'price' => 43000,
                'cycle' => 'bulanan',
                'start' => '2026-01-20',
                'due' => '2027-01-20',
                'status' => 'aktif',
                'logo' => 'https://cdn.simpleicons.org/google/4285F4',
            ],
            [
                'name' => 'GitHub Copilot',
                'price' => 155000,
                'cycle' => 'bulanan',
                'start' => '2026-03-01',
                'due' => '2027-01-01',
                'status' => 'aktif',
                'logo' => 'https://cdn.simpleicons.org/github/EAECEF',
            ],
            [
                'name' => 'YouTube Premium',
                'price' => 59000,
                'cycle' => 'bulanan',
                'start' => '2026-03-12',
                'due' => '2027-01-12',
                'status' => 'aktif',
                'logo' => 'https://cdn.simpleicons.org/youtube/FF0000',
            ],
            [
                'name' => 'Apple Music',
                'price' => 55000,
                'cycle' => 'bulanan',
                'start' => '2026-06-08',
                'due' => '2027-01-08',
                'status' => 'aktif',
                'logo' => 'https://cdn.simpleicons.org/applemusic/FA243C',
            ],
            [
                'name' => 'Notion Plus',
                'price' => 128000,
                'cycle' => 'bulanan',
                'start' => '2026-04-18',
                'due' => '2027-01-18',
                'status' => 'aktif',
                'logo' => 'https://cdn.simpleicons.org/notion/EAECEF',
            ],
            [
                'name' => 'iCloud+ 50GB',
                'price' => 15000,
                'cycle' => 'bulanan',
                'start' => '2026-01-03',
                'due' => '2027-01-03',
                'status' => 'nonaktif',
                'logo' => 'https://cdn.simpleicons.org/icloud/3693F3',
            ],
            [
                'name' => 'Microsoft 365 Personal',
                'price' => 959000,
                'cycle' => 'tahunan',
                'start' => '2026-01-15',
                'due' => '2027-01-15',
                'status' => 'aktif',
                'logo' => 'https://placehold.co/128x128/1A1C20/F5A623?text=M365',
            ],
        ];

        $index = 0;
        foreach ($subscriptions as $data) {
            $category = $categories[$index % count($categories)];
            $method = $methods[$index % count($methods)];

            $subscription = new Subscription();
            $subscription->user_id = $user->id;
            $subscription->category_id = $category->id;
            $subscription->payment_method_id = $method->id;
            $subscription->name = $data['name'];
            $subscription->logo = $data['logo'];
            $subscription->price = $data['price'];
            $subscription->billing_cycle = $data['cycle'];
            $subscription->start_date = $data['start'];
            $subscription->next_due_date = $data['due'];
            $subscription->status = $data['status'];
            $subscription->save();

            $index++;
        }
    }
}
