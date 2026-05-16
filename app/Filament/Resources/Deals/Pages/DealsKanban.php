<?php

declare(strict_types=1);

namespace App\Filament\Resources\Deals\Pages;

use App\Filament\Resources\Deals\DealResource;
use App\Models\Deal;
use App\Models\Stage;
use AlessandroNuunes\FilamentKanban\Pages\KanbanBoard;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

class DealsKanban extends KanbanBoard
{
    protected static string $resource = DealResource::class;

    protected static string $model = Deal::class;

    protected static string $recordStatusAttribute = 'stage_id';

    protected static string $recordTitleAttribute = 'title';

    protected static string|\UnitEnum|null $navigationGroup = 'Deals';

    protected static ?string $navigationLabel = 'Pipeline';

    protected static ?int $navigationSort = 2;

    protected static string $cardView = 'kanban.deal-card';

    protected function statuses(): Collection
    {
        $colorMap = [
            '#6366f1' => 'primary',
            '#f59e0b' => 'warning',
            '#3b82f6' => 'info',
            '#10b981' => 'success',
        ];

        return Stage::orderBy('order')->get()->map(fn (Stage $stage) => [
            'id' => (string) $stage->id,
            'title' => $stage->name,
            'color' => $colorMap[$stage->color] ?? 'gray',
        ]);
    }

    protected function getBaseQuery(): Builder
    {
        $query = Deal::query()->where('status', 'open')->with('customer', 'stage');

        $user = auth()->user();

        if ($user->hasRole('admin')) {
            return $query;
        }

        if ($user->hasRole('sales_manager')) {
            return $query->whereHas('assignedTo', fn ($q) => $q->where('manager_id', $user->id));
        }

        return $query->where('assigned_to', $user->id);
    }

    protected function onStatusChanged(
        int|string $recordId,
        string $newStatus,
        array $fromOrderedIds,
        array $toOrderedIds,
    ): void {
        Deal::find($recordId)?->update([static::$recordStatusAttribute => $newStatus]);
    }
}
