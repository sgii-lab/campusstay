<?php

namespace App\Filament\Resources\AuditLogs;

use App\Filament\Resources\AuditLogs\Pages\ListAuditLogs;
use App\Modules\Identity\Enums\Permission;
use App\Modules\Platform\Models\AuditLog;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class AuditLogResource extends Resource
{
    protected static ?string $model = AuditLog::class;

    protected static ?string $navigationLabel = 'Audit log';

    protected static ?string $slug = 'audit-log';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedClipboardDocumentList;

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('id', 'desc')
            ->modifyQueryUsing(fn (Builder $query) => $query->with('actor'))
            ->columns([
                TextColumn::make('occurred_at')->label('When')->sortable()->dateTime(timezone: config('campusstay.timezone')),
                TextColumn::make('action')->badge(),
                TextColumn::make('actor')
                    ->label('Who')
                    ->state(fn (AuditLog $record): string => match (true) {
                        $record->actor !== null => $record->actor->name,
                        $record->actor_id !== null => "Deleted user {$record->actor_id}",
                        default => 'System',
                    }),
                TextColumn::make('subject')->state(fn (AuditLog $record): string => "{$record->subject_type} {$record->subject_id}"),
                TextColumn::make('details')
                    ->state(fn (AuditLog $record): string => $record->changes === [] ? '' : (string) json_encode($record->changes, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES))
                    ->wrap(),
                TextColumn::make('ip_address')->label('IP address'),
            ])
            ->filters([
                SelectFilter::make('action')->options(
                    fn (): array => AuditLog::query()->distinct()->orderBy('action')->pluck('action', 'action')->all(),
                ),
            ]);
    }

    public static function canViewAny(): bool
    {
        return (bool) auth()->user()?->hasPermission(Permission::AuditView);
    }

    public static function getPages(): array
    {
        return ['index' => ListAuditLogs::route('/')];
    }
}
