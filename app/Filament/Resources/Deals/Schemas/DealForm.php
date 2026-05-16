<?php

namespace App\Filament\Resources\Deals\Schemas;

use App\Models\User;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class DealForm
{
    public static function configure(Schema $schema): Schema
    {
        $user = auth()->user();

        $fields = [
            TextInput::make('title')->label('Deal Title')->required(),
            Select::make('customer_id')
                ->relationship('customer', 'name')
                ->searchable()
                ->preload()
                ->required(),
            TextInput::make('value')->required()->numeric()->prefix('$')->default(0.0),
            Select::make('stage_id')
                ->label('Stage')
                ->relationship('stage', 'name')
                ->required(),
            DatePicker::make('expected_close_date'),
            Select::make('status')
                ->options(['open' => 'Open', 'won' => 'Won', 'lost' => 'Lost'])
                ->default('open')
                ->required(),
        ];

        if ($user->hasRole('admin')) {
            $fields[] = Select::make('assigned_to')
                ->label('Assigned To')
                ->relationship('assignedTo', 'name')
                ->searchable()
                ->preload()
                ->required();
        } elseif ($user->hasRole('sales_manager')) {
            $fields[] = Select::make('assigned_to')
                ->label('Assigned To')
                ->options(fn () => User::where('manager_id', $user->id)->pluck('name', 'id'))
                ->searchable()
                ->preload()
                ->required();
        } else {
            $fields[] = Hidden::make('assigned_to')->default($user->id);
        }

        return $schema->components($fields);
    }
}
