<?php

namespace App\Filament\Widgets;

use App\Models\Product;
use Filament\Widgets\ChartWidget;

class ProductSalesChart extends ChartWidget
{
    protected ?string $heading = 'Product Sales Chart';

    protected function getData(): array
    {
        $products = Product::withSum('orderItems as total_sold', 'quantity')
            ->get()
            ->sortByDesc('total_sold')
            ->take(10);
        return [
            'datasets' => [
                [
                    'label' => 'Quantity Sold',
                    'data' => $products->pluck('total_sold')->map(fn ($value) => $value ?? 0)->toArray(),
                    'backgroundColor' => '#34d399', // لون أخضر مريح للعين
                ],
            ],
            'labels' => $products->pluck('name')->toArray(),
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}
