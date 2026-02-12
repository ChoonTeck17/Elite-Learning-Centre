<?php
// app/Filament/Widgets/SubjectDistributionChart.php

namespace App\Filament\Widgets;

use App\Models\Enquiry;
use Filament\Widgets\ChartWidget;

class SubjectDistributionChart extends ChartWidget
{
    protected static ?string $heading = 'Enquiries by Subject';
    
    protected static ?int $sort = 2;
    
    protected int | string | array $columnSpan = 1;

    protected function getData(): array
    {
        $data = Enquiry::selectRaw('interest, COUNT(*) as count')
            ->whereNotNull('interest')
            ->groupBy('interest')
            ->pluck('count', 'interest')
            ->toArray();
        
        return [
            'datasets' => [
                [
                    'label' => 'Enquiries',
                    'data' => array_values($data),
                    'backgroundColor' => [
                        'rgba(255, 99, 132, 0.8)',
                        'rgba(54, 162, 235, 0.8)',
                        'rgba(255, 206, 86, 0.8)',
                        'rgba(75, 192, 192, 0.8)',
                        'rgba(153, 102, 255, 0.8)',
                        'rgba(255, 159, 64, 0.8)',
                    ],
                ],
            ],
            'labels' => array_keys($data),
        ];
    }

    protected function getType(): string
    {
        return 'doughnut'; 
    }
}