<?php

namespace App\Filament\Resources\Lessons;

use App\Filament\Resources\Lessons\Pages\ManageLessons;
use App\Models\Lesson;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\CheckboxList;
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

class LessonResource extends Resource
{
    protected static ?string $model = Lesson::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $modelLabel = 'درس';

    protected static ?string $pluralModelLabel = 'درس‌ها';

    protected static ?string $navigationLabel = 'درس‌ها';

    protected static string|\UnitEnum|null $navigationGroup = 'آموزش';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('course_module_id')
                    ->label('فصل')
                    ->relationship('module', 'title')
                    ->searchable()
                    ->preload()
                    ->required(),
                TextInput::make('title')
                    ->label('عنوان')
                    ->required()
                    ->maxLength(255),
                TextInput::make('slug')
                    ->label('شناسهٔ نشانی')
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->maxLength(255),
                TextInput::make('duration_seconds')
                    ->label('مدت (ثانیه)')
                    ->numeric()
                    ->required()
                    ->default(120),
                TextInput::make('passing_accuracy')
                    ->label('دقت قبولی (درصد)')
                    ->numeric()
                    ->required()
                    ->default(90),
                TextInput::make('passing_wpm')
                    ->label('سرعت قبولی (کلمه در دقیقه)')
                    ->numeric()
                    ->required()
                    ->default(0),
                TextInput::make('position')
                    ->label('ترتیب')
                    ->numeric()
                    ->required()
                    ->default(0),
                Toggle::make('is_free')
                    ->label('رایگان')
                    ->default(false),
                Toggle::make('is_published')
                    ->label('منتشر شده')
                    ->default(false),
                Textarea::make('instructions')
                    ->label('راهنما')
                    ->rows(3)
                    ->columnSpanFull(),
                Textarea::make('content')
                    ->label('متن تمرین')
                    ->rows(8)
                    ->required()
                    ->columnSpanFull(),
                CheckboxList::make('prerequisites')
                    ->label('درس‌های پیش‌نیاز')
                    ->relationship('prerequisites', 'title')
                    ->searchable()
                    ->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')->label('عنوان')->searchable()->sortable(),
                TextColumn::make('module.course.title')->label('دوره')->searchable(),
                TextColumn::make('module.title')->label('فصل')->searchable(),
                IconColumn::make('is_free')->label('دسترسی رایگان')->boolean(),
                IconColumn::make('is_published')->label('انتشار')->boolean(),
                TextColumn::make('position')->label('ترتیب')->sortable(),
            ])
            ->filters([
                SelectFilter::make('course_module_id')
                    ->label('فصل')
                    ->relationship('module', 'title'),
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
            'index' => ManageLessons::route('/'),
        ];
    }
}
