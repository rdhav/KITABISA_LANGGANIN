<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    // Biaya per bulan tiap kategori, hanya langganan aktif (untuk grafik donat)
    public static function chartData($userId)
    {
        $categories    = Category::where('user_id', $userId)->orderBy('name')->get();
        $subscriptions = Subscription::where('user_id', $userId)->where('status', 'aktif')->get();

        $labels = [];
        $totals = [];
        $colors = [];

        foreach ($categories as $category) {
            $total = 0;
            foreach ($subscriptions as $s) {
                if ($s->category_id == $category->id) {
                    $total = $total + $s->monthlyCost();
                }
            }

            if ($total > 0) {
                $labels[] = $category->name;
                $totals[] = round($total);
                $colors[] = $category->color;
            }
        }

        return ['labels' => $labels, 'totals' => $totals, 'colors' => $colors];
    }
}
