<?php

namespace App\Filament\Resources\Orders;

use App\Filament\Resources\Orders\Pages\ManageOrders;
use App\Models\Order;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class OrderResource extends Resource
{
    protected static ?string $model = Order::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $modelLabel = 'سفارش';

    protected static ?string $pluralModelLabel = 'سفارش‌ها';

    protected static ?string $navigationLabel = 'سفارش‌ها';

    protected static string|\UnitEnum|null $navigationGroup = 'فروش';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('order_number')->label('شماره سفارش')->searchable(),
                TextColumn::make('user.email')->label('ایمیل کاربر')->searchable(),
                TextColumn::make('package_name')->label('بسته'),
                TextColumn::make('amount_irr')->label('مبلغ (ریال)')->numeric(decimalPlaces: 0)->sortable(),
                TextColumn::make('status')
                    ->label('وضعیت')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        Order::STATUS_PENDING => 'در انتظار پرداخت',
                        Order::STATUS_PAID => 'پرداخت‌شده',
                        Order::STATUS_FAILED => 'ناموفق',
                        default => $state,
                    })
                    ->color(fn (string $state): string => match ($state) {
                        Order::STATUS_PAID => 'success',
                        Order::STATUS_FAILED => 'danger',
                        default => 'warning',
                    }),
                TextColumn::make('reference_id')->label('شماره پیگیری')->toggleable(),
                TextColumn::make('paid_at')->label('زمان پرداخت')->dateTime()->sortable(),
                TextColumn::make('expires_at')->label('پایان دسترسی')->dateTime()->toggleable(),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->label('وضعیت')
                    ->options([
                        Order::STATUS_PENDING => 'در انتظار پرداخت',
                        Order::STATUS_PAID => 'پرداخت‌شده',
                        Order::STATUS_FAILED => 'ناموفق',
                    ]),
            ]);
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageOrders::route('/'),
        ];
    }
}
