<?php

declare(strict_types=1);

namespace App\Filament\Widgets;

use App\Models\Customer;
use App\Models\Deal;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class CrmStatsOverview extends BaseWidget
{
    protected function getStats(): array
    {
        $user = auth()->user();

        $customersQuery = Customer::query();
        $dealsQuery = Deal::query();
        $wonQuery = Deal::where('status', 'won');

        if ($user->hasRole('admin')) {
            // no filter
        } elseif ($user->hasRole('sales_manager')) {
            $customersQuery->where(function ($q) use ($user) {
                $q->whereNull('assigned_to')
                  ->orWhereHas('assignedTo', fn ($q) => $q->where('manager_id', $user->id));
            });
            $dealsQuery->whereHas('assignedTo', fn ($q) => $q->where('manager_id', $user->id));
            $wonQuery->whereHas('assignedTo', fn ($q) => $q->where('manager_id', $user->id));
        } else {
            $customersQuery->where('assigned_to', $user->id);
            $dealsQuery->where('assigned_to', $user->id);
            $wonQuery->where('assigned_to', $user->id);
        }

        return [
            Stat::make('Total Customers', $customersQuery->count())
                ->description('All customers')
                ->descriptionIcon('heroicon-o-user-group'),
            Stat::make('Open Deals', $dealsQuery->where('status', 'open')->count())
                ->description('Active deals in pipeline')
                ->descriptionIcon('heroicon-o-currency-dollar'),
            Stat::make('Won Deals Value', '$' . number_format((float) $wonQuery->sum('value'), 0))
                ->description('Total closed-won revenue')
                ->descriptionIcon('heroicon-o-banknotes'),
        ];
    }
}
