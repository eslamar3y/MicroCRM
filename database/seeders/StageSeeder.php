<?php

namespace Database\Seeders;

use App\Models\Stage;
use Illuminate\Database\Seeder;

class StageSeeder extends Seeder
{
    public function run(): void
    {
        if (Stage::count() > 0) {
            return;
        }

        $stages = [
            ['name' => 'جديد',      'order' => 1, 'color' => '#6366f1'],
            ['name' => 'تواصل',     'order' => 2, 'color' => '#f59e0b'],
            ['name' => 'عرض سعر',  'order' => 3, 'color' => '#3b82f6'],
            ['name' => 'مغلق',      'order' => 4, 'color' => '#10b981'],
        ];

        foreach ($stages as $stage) {
            Stage::create($stage);
        }
    }
}
