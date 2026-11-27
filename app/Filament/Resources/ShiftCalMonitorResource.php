<?php

namespace App\Filament\Resources;

use BackedEnum;
use Filament\Actions\ViewAction;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use UnitEnum;

abstract class ShiftCalMonitorResource extends Resource
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCalendarDays;

    protected static string|UnitEnum|null $navigationGroup = 'ShiftCal';

    protected static string $monitorUserRelation = 'user';

    protected static string $monitorAppRelation = 'app';

    /** @var array<string, string> */
    protected static array $monitorFields = [];

    public static function canCreate(): bool
    {
        return false;
    }

    public static function canEdit(Model $record): bool
    {
        return false;
    }

    public static function canDelete(Model $record): bool
    {
        return false;
    }

    public static function canDeleteAny(): bool
    {
        return false;
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->with([static::$monitorUserRelation, static::$monitorAppRelation]);
    }

    protected static function isBooleanField(string $field): bool
    {
        return in_array($field, ['enabled', 'shared_updates', 'shared_cancellations', 'show_details', 'work_enabled', 'duty_enabled', 'plan_enabled'], true);
    }

    public static function infolist(Schema $schema): Schema
    {
        $entries = [
            TextEntry::make('id')->label('Kayıt kimliği')->copyable(),
            TextEntry::make(static::$monitorAppRelation.'.name')->label('Uygulama'),
            TextEntry::make(static::$monitorUserRelation.'.name')->label('Kullanıcı'),
            TextEntry::make(static::$monitorUserRelation.'.email')->label('E-posta')->copyable(),
        ];
        foreach (static::$monitorFields as $field => $label) {
            $entry = TextEntry::make($field)->label($label)->placeholder('—');
            if (str_ends_with($field, '_at')) {
                $entry->dateTime('d.m.Y H:i');
            } elseif (static::isBooleanField($field)) {
                $entry->formatStateUsing(fn ($state): string => $state ? 'Evet' : 'Hayır');
            }
            $entries[] = $entry;
        }
        $entries[] = TextEntry::make('created_at')->label('Oluşturulma')->dateTime('d.m.Y H:i');
        $entries[] = TextEntry::make('updated_at')->label('Güncellenme')->dateTime('d.m.Y H:i');

        return $schema->columns(2)->components($entries);
    }

    public static function table(Table $table): Table
    {
        $columns = [
            TextColumn::make(static::$monitorAppRelation.'.name')->label('Uygulama')->searchable()->sortable(),
            TextColumn::make(static::$monitorUserRelation.'.name')->label('Kullanıcı')->searchable()->sortable(),
            TextColumn::make(static::$monitorUserRelation.'.email')->label('E-posta')->searchable()->copyable(),
        ];
        foreach (static::$monitorFields as $field => $label) {
            if (static::isBooleanField($field)) {
                $columns[] = IconColumn::make($field)->label($label)->boolean()->sortable()->toggleable();

                continue;
            }
            $column = TextColumn::make($field)->label($label)->sortable()->toggleable()->placeholder('—');
            if (str_ends_with($field, '_at')) {
                $column->dateTime('d.m.Y H:i');
            } else {
                $column->searchable()->limit(60);
            }
            if (in_array($field, ['status', 'state', 'type'], true)) {
                $column->badge();
            }
            $columns[] = $column;
        }
        $columns[] = TextColumn::make('created_at')->label('Oluşturulma')->dateTime('d.m.Y H:i')->sortable();
        $columns[] = TextColumn::make('updated_at')->label('Güncellenme')->dateTime('d.m.Y H:i')->sortable()->toggleable(isToggledHiddenByDefault: true);
        $columns[] = TextColumn::make('id')->label('Kayıt kimliği')->searchable()->copyable()->toggleable(isToggledHiddenByDefault: true);
        $filters = [
            SelectFilter::make('app')->label('Uygulama')->relationship(static::$monitorAppRelation, 'name')->searchable()->preload(),
            SelectFilter::make('user')->label('Kullanıcı')->relationship(static::$monitorUserRelation, 'email')->searchable(),
        ];
        foreach (['status', 'state', 'type'] as $field) {
            if (isset(static::$monitorFields[$field])) {
                $filters[] = SelectFilter::make($field)->label(static::$monitorFields[$field])
                    ->options(fn (): array => static::getEloquentQuery()->reorder()->distinct()->pluck($field, $field)->all());
            }
        }

        return $table->columns($columns)->filters($filters)
            ->recordActions([ViewAction::make()->label('Detay')])
            ->defaultSort('created_at', 'desc')->paginationPageOptions([20, 50, 100])->persistFiltersInSession();
    }
}
