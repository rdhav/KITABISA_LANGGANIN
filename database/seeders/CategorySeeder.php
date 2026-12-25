<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\User;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $user = User::first();
        if (!$user) {
            $user = new User();
            $user->name = 'Alvin Dwi Ardha';
            $user->email = 'alvin@langganin.test';
            $user->password = bcrypt('password123');
            $user->save();
        }

        $categories = [
            ['name' => 'Hiburan', 'color' => '#F87171'],
            ['name' => 'Musik', 'color' => '#34D399'],
            ['name' => 'Produktivitas', 'color' => '#F5A623'],
            ['name' => 'Penyimpanan Cloud', 'color' => '#A78BFA'],
            ['name' => 'Developer Tools', 'color' => '#60A5FA'],
        ];

        foreach ($categories as $data) {
            $category = new Category();
            $category->user_id = $user->id;
            $category->name = $data['name'];
            $category->color = $data['color'];
            $category->save();
        }
    }
}
