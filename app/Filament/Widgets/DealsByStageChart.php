<?php

declare(strict_types=1);

namespace App\Filament\Widgets;

use App\Models\Deal;
use App\Models\Stage;
use Filament\Widgets\ChartWidget;

class DealsByStageChart extends ChartWidget
{
    protected ?string $heading = 'Open Deals by Stage';

    protected int|string|array $columnSpan = 1;

    protected function getData(): array
    {
        $stages = Stage::orderBy('order')->get();
        $data = [];
        $colors = [];

        foreach ($stages as $stage) {
            $data[] = Deal::where('stage_id', $stage->id)->where('status', 'open')->count();
            $colors[] = $stage->color ?? '#6b7280';
        }

        return [
            'datasets' => [
                [
                    'label' => 'Deals',
                    'data' => $data,
                    'backgroundColor' => $colors,
                    'borderColor' => $colors,
                    'borderWidth' => 1,
                ],
            ],
            'labels' => $stages->pluck('name')->toArray(),
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }

    public static function canView(): bool
    {
        return auth()->user()?->hasRole('admin');
    }
}
