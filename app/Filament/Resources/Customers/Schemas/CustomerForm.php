<?php

namespace App\Filament\Resources\Customers\Schemas;

use App\Models\User;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class CustomerForm
{
    public static function configure(Schema $schema): Schema
    {
        $user = auth()->user();

        $fields = [
            TextInput::make('name')->required(),
            TextInput::make('email')->label('Email address')->email()->required(),
            TextInput::make('phone')->tel()->default(null),
            TextInput::make('company')->default(null),
            Select::make('status')
                ->options(['active' => 'Active', 'inactive' => 'Inactive'])
                ->default('active')
                ->required(),
        ];

        if ($user->hasRole('admin')) {
            $fields[] = Select::make('created_by')
                ->label('Created By')
                ->relationship('createdBy', 'name')
                ->searchable()
                ->preload()
                ->required();
            $fields[] = Select::make('assigned_to')
                ->label('Assigned To (Sales Person)')
                ->relationship('assignedTo', 'name')
                ->searchable()
                ->preload()
                ->nullable();
        } elseif ($user->hasRole('sales_manager')) {
            $fields[] = Hidden::make('created_by')->default($user->id);
            $fields[] = Select::make('assigned_to')
                ->label('Assign To (Sales Person)')
                ->options(fn () => User::where('manager_id', $user->id)->pluck('name', 'id'))
                ->searchable()
                ->preload()
                ->nullable();
        } else {
            $fields[] = Hidden::make('created_by')->default($user->id);
            $fields[] = Hidden::make('assigned_to')->default($user->id);
        }

        return $schema->components($fields);
    }
}
