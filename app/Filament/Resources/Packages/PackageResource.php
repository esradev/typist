<?php

namespace App\Filament\Resources\Packages;

use App\Filament\Resources\Packages\Pages\ManagePackages;
use App\Models\Package;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class PackageResource extends Resource
{
    protected static ?string $model = Package::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $modelLabel = 'بسته';

    protected static ?string $pluralModelLabel = 'بسته‌ها';

    protected static ?string $navigationLabel = 'بسته‌ها';

    protected static string|\UnitEnum|null $navigationGroup = 'فروش';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('نام')
                    ->required()
                    ->maxLength(255),
                TextInput::make('slug')
                    ->label('شناسهٔ نشانی')
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->maxLength(255),
                TextInput::make('price_irr')
                    ->label('قیمت (ریال)')
                    ->numeric()
                    ->minValue(1)
                    ->required(),
                TextInput::make('access_days')
                    ->label('مدت دسترسی (روز؛ خالی = نامحدود)')
                    ->numeric()
                    ->minValue(1),
                TextInput::make('position')
                    ->label('ترتیب')
                    ->numeric()
                    ->required()
                    ->default(0),
                Toggle::make('is_active')
                    ->label('فعال برای خرید')
                    ->default(false),
                Textarea::make('description')
                    ->label('توضیحات')
                    ->rows(4)
                    ->columnSpanFull(),
                CheckboxList::make('courses')
                    ->label('دوره‌های این بسته')
                    ->relationship('courses', 'title')
                    ->searchable()
                    ->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->label('نام')->searchable()->sortable(),
                TextColumn::make('price_irr')
                    ->label('قیمت (ریال)')
                    ->numeric(decimalPlaces: 0)
                    ->sortable(),
                TextColumn::make('access_days')
                    ->label('مدت دسترسی')
                    ->formatStateUsing(fn (?int $state): string => $state ? "{$state} روز" : 'نامحدود'),
                TextColumn::make('courses_count')->label('تعداد دوره‌ها')->counts('courses'),
                IconColumn::make('is_active')->label('فعال')->boolean(),
            ])
            ->filters([
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManagePackages::route('/'),
        ];
    }
}
