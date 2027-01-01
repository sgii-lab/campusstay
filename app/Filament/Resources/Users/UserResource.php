<?php

namespace App\Filament\Resources\Users;

use App\Filament\Resources\Users\Pages\ListUsers;
use App\Models\User;
use App\Modules\Identity\Actions\GrantRole;
use App\Modules\Identity\Actions\ReinstateUser;
use App\Modules\Identity\Actions\RevokeRole;
use App\Modules\Identity\Actions\SuspendUser;
use App\Modules\Identity\Enums\AccountStatus;
use App\Modules\Identity\Enums\Permission;
use App\Modules\Identity\Enums\Role;
use App\Modules\Identity\Enums\WorkspaceType;
use App\Modules\Identity\Models\RoleAssignment;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Enums\RecordActionsPosition;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class UserResource extends Resource
{
    protected static ?string $model = User::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUsers;

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->modifyQueryUsing(fn (Builder $query) => $query->with(['currentRoles', 'studentProfile']))
            ->columns([
                TextColumn::make('name')->description(fn (User $record): string => $record->email)->searchable(['name', 'email']),
                TextColumn::make('access')
                    ->state(fn (User $record): array => array_values(array_filter([
                        $record->studentProfile ? 'Student' : null,
                        ...$record->currentRoles->map(fn (RoleAssignment $assignment): string => match ($assignment->role->workspaceType()) {
                            WorkspaceType::Organisation => 'Organisation: '.$assignment->role->label(),
                            WorkspaceType::Institution => 'Institution: '.$assignment->role->label(),
                            null => $assignment->role->label(),
                        }),
                    ])))
                    ->badge(),
                TextColumn::make('status')
                    ->badge()
                    ->formatStateUsing(fn (AccountStatus $state): string => ucfirst($state->value))
                    ->color(fn (AccountStatus $state): string => $state === AccountStatus::Active ? 'success' : 'danger')
                    ->tooltip(fn (User $record): ?string => $record->suspension_reason),
                TextColumn::make('verified')->label('Email verified')->state(fn (User $record): string => $record->hasVerifiedEmail() ? 'Yes' : 'No'),
                TextColumn::make('created_at')->label('Registered')->date()->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')->options(['active' => 'Active', 'suspended' => 'Suspended']),
            ])
            ->recordActions([
                ActionGroup::make([
                    Action::make('suspend')
                        ->color('danger')
                        ->visible(fn (User $record): bool => $record->isActive() && self::maySuspend($record))
                        ->modalDescription('The user is signed out everywhere immediately and cannot sign in again until reinstated.')
                        ->schema([
                            Textarea::make('reason')->required()->maxLength(1000),
                        ])
                        ->action(fn (User $record, array $data, SuspendUser $suspendUser) => $suspendUser($record, auth()->user(), $data['reason']))
                        ->successNotificationTitle('Account suspended'),
                    Action::make('reinstate')
                        ->visible(fn (User $record): bool => $record->status === AccountStatus::Suspended && self::maySuspend($record))
                        ->requiresConfirmation()
                        ->action(fn (User $record, ReinstateUser $reinstateUser) => $reinstateUser($record, auth()->user()))
                        ->successNotificationTitle('Account reinstated'),
                    Action::make('platformRole')
                        ->label('Platform role')
                        ->rateLimit(6)
                        ->visible(fn (User $record): bool => self::mayManageRoles() && $record->isActive() && ! $record->is(auth()->user()))
                        ->modalDescription('Platform staff can see other people\'s information. The user is signed out and must set up an authenticator app.')
                        ->fillForm(fn (User $record): array => ['role' => $record->roleIn(null)?->value])
                        ->schema([
                            Select::make('role')->options(Role::optionsFor(null))->placeholder('No platform role'),
                            TextInput::make('password')->label('Your password')->password()->required()->currentPassword(),
                        ])
                        ->action(function (User $record, array $data, GrantRole $grantRole, RevokeRole $revokeRole): void {
                            blank($data['role'])
                                ? $revokeRole($record, null, auth()->user())
                                : $grantRole($record, Role::from($data['role']), null, auth()->user());
                        })
                        ->successNotificationTitle('Platform role updated'),
                ])->label('Actions'),
            ], position: RecordActionsPosition::BeforeColumns);
    }

    public static function canViewAny(): bool
    {
        return (bool) auth()->user()?->hasPermission(Permission::UsersView);
    }

    private static function mayManageRoles(): bool
    {
        return (bool) auth()->user()?->hasPermission(Permission::PlatformRolesManage);
    }

    /**
     * Only hides buttons. The actions make the same checks themselves.
     */
    private static function maySuspend(User $record): bool
    {
        return ! $record->is(auth()->user())
            && auth()->user()?->hasPermission(Permission::UsersSuspend)
            && (! $record->isPlatformStaff() || self::mayManageRoles());
    }

    public static function getPages(): array
    {
        return ['index' => ListUsers::route('/')];
    }
}
