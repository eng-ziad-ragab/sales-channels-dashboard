<?php
namespace App\Filament\Resources\Products;

use App\Filament\Resources\Products\Pages\CreateProduct;
use App\Filament\Resources\Products\Pages\EditProduct;
use App\Filament\Resources\Products\Pages\ListProducts;
use App\Filament\Resources\Products\Schemas\ProductForm;
use App\Filament\Resources\Products\Tables\ProductsTable;
use App\Models\Product;
use BackedEnum;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ProductResource extends Resource
{
    protected static ?string $model = Product::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'Product';

    public static function form(Schema $schema): Schema
    {
        return ProductForm::configure($schema
                ->schema([
                    TextInput::make('name')->required()->maxLength(255),
                    TextInput::make('sku')->label('SKU')->required()->unique(ignoreRecord: true),
                    Textarea::make('description')->nullable()->columnSpanFull(),
                    TextInput::make('price')->numeric()->prefix('$')->required(),
                    TextInput::make('stock_quantity')->numeric()->label('Stock Quantity')->default(0)->required(),
                ]));
    }

    public static function table(Table $table): Table
    {
        return ProductsTable::configure($table
                ->columns([
                    TextColumn::make('name')->searchable()->sortable(),
                    TextColumn::make('sku')->label('SKU')->searchable(),
                    TextColumn::make('price')->money('USD')->sortable(),
                    TextColumn::make('stock_quantity')->label('Stock')->sortable(),
                    TextColumn::make('created_at')->dateTime()->toggleable(isToggledHiddenByDefault: true),

                ])
                ->filters([
                    //
                ])
                ->actions([
                    //
                ])
                ->bulkActions([
                    //
                ]));
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index'  => ListProducts::route('/'),
            'create' => CreateProduct::route('/create'),
            'edit'   => EditProduct::route('/{record}/edit'),
        ];
    }
}
