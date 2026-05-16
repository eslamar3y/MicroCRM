<?php

declare(strict_types=1);

namespace App\Filament\Widgets;

use App\Models\Deal;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\DB;

class MonthlyRevenueChart extends ChartWidget
{
    protected ?string $heading = 'Monthly Won Revenue';

    protected int|string|array $columnSpan = 1;

    protected function getData(): array
    {
        $data = Deal::select(
            DB::raw('MONTH(created_at) as month'),
            DB::raw('YEAR(created_at) as year'),
            DB::raw('SUM(value) as total')
        )
            ->where('status', 'won')
            ->groupBy('year', 'month')
            ->orderBy('year')
            ->orderBy('month')
            ->get();

        $months = collect(range(1, 12))->map(fn ($m) => \Carbon\Carbon::create()->month($m)->format('M'));

        $values = collect(range(1, 12))->map(function ($m) use ($data) {
            $match = $data->first(fn ($d) => (int) $d->month === $m);
            return $match ? (float) $match->total : 0;
        });

        return [
            'datasets' => [
                [
                    'label' => 'Revenue',
                    'data' => $values->toArray(),
                    'backgroundColor' => '#10b981',
                    'borderColor' => '#059669',
                    'fill' => false,
                    'tension' => 0.3,
                ],
            ],
            'labels' => $months->toArray(),
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }

    public static function canView(): bool
    {
        return auth()->user()?->hasRole('admin');
    }
}
