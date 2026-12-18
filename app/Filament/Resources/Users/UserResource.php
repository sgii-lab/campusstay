<?php

namespace App\Filament\Resources\Users;

use App\Filament\Resources\Users\Pages\ListUsers;
use App\Models\User;
use App\Modules\Identity\Actions\ReinstateUser;
use App\Modules\Identity\Actions\SuspendUser;
use App\Modules\Identity\Enums\AccountStatus;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\Textarea;
use Filament\Resources\Resource;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class UserResource extends Resource
{
    protected static ?string $model = User::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUsers;

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('name')->searchable(),
                TextColumn::make('email')->searchable(),
                TextColumn::make('role')->badge(),
                TextColumn::make('status')
                    ->badge()
                    ->formatStateUsing(fn (AccountStatus $state): string => ucfirst($state->value))
                    ->color(fn (AccountStatus $state): string => $state === AccountStatus::Active ? 'success' : 'danger')
                    ->tooltip(fn (User $record): ?string => $record->suspension_reason),
                TextColumn::make('email_verified_at')->label('Email verified')->date()->placeholder('No'),
                TextColumn::make('created_at')->label('Registered')->date()->sortable(),
            ])
            ->filters([
                SelectFilter::make('role')->options(['student' => 'Student', 'landlord' => 'Landlord', 'admin' => 'Admin']),
                SelectFilter::make('status')->options(['active' => 'Active', 'suspended' => 'Suspended']),
            ])
            ->recordActions([
                Action::make('suspend')
                    ->color('danger')
                    ->visible(fn (User $record): bool => $record->isActive() && ! $record->is(auth()->user()))
                    ->modalDescription('The user is signed out everywhere immediately and cannot sign in again until reinstated.')
                    ->schema([
                        Textarea::make('reason')->required()->maxLength(1000),
                    ])
                    ->action(fn (User $record, array $data, SuspendUser $suspendUser) => $suspendUser($record, auth()->user(), $data['reason']))
                    ->successNotificationTitle('Account suspended'),
                Action::make('reinstate')
                    ->visible(fn (User $record): bool => $record->status === AccountStatus::Suspended)
                    ->requiresConfirmation()
                    ->action(fn (User $record, ReinstateUser $reinstateUser) => $reinstateUser($record))
                    ->successNotificationTitle('Account reinstated'),
            ]);
    }

    public static function getPages(): array
    {
        return ['index' => ListUsers::route('/')];
    }
}
