<?php

namespace App\Filament\Resources\Courses;

use App\Filament\Resources\Courses\Pages\ManageCourses;
use App\Models\Course;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class CourseResource extends Resource
{
    protected static ?string $model = Course::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $modelLabel = 'دوره';

    protected static ?string $pluralModelLabel = 'دوره‌ها';

    protected static ?string $navigationLabel = 'دوره‌ها';

    protected static string|\UnitEnum|null $navigationGroup = 'آموزش';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->label('عنوان')
                    ->required()
                    ->maxLength(255),
                TextInput::make('slug')
                    ->label('شناسهٔ نشانی')
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->maxLength(255),
                Select::make('level')
                    ->label('سطح')
                    ->options([
                        'beginner' => 'مقدماتی',
                        'intermediate' => 'متوسط',
                        'advanced' => 'پیشرفته',
                    ])
                    ->required(),
                TextInput::make('estimated_minutes')
                    ->label('مدت تقریبی (دقیقه)')
                    ->numeric()
                    ->required()
                    ->default(0),
                TextInput::make('position')
                    ->label('ترتیب نمایش')
                    ->numeric()
                    ->required()
                    ->default(0),
                Toggle::make('is_published')
                    ->label('منتشر شده')
                    ->default(false),
                Textarea::make('summary')
                    ->label('خلاصه')
                    ->rows(3)
                    ->columnSpanFull(),
                Textarea::make('description')
                    ->label('توضیحات')
                    ->rows(8)
                    ->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')->label('عنوان')->searchable()->sortable(),
                TextColumn::make('level')
                    ->label('سطح')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'beginner' => 'مقدماتی',
                        'intermediate' => 'متوسط',
                        'advanced' => 'پیشرفته',
                        default => $state,
                    }),
                TextColumn::make('modules_count')->label('تعداد فصل‌ها')->counts('modules'),
                IconColumn::make('is_published')->label('انتشار')->boolean(),
                TextColumn::make('position')->label('ترتیب')->sortable(),
            ])
            ->filters([
                SelectFilter::make('level')
                    ->label('سطح')
                    ->options([
                        'beginner' => 'مقدماتی',
                        'intermediate' => 'متوسط',
                        'advanced' => 'پیشرفته',
                    ]),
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
            'index' => ManageCourses::route('/'),
        ];
    }
}
