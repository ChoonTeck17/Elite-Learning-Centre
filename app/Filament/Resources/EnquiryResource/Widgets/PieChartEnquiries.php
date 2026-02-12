<?php
// app/Filament/Widgets/EnquiriesChart.php

namespace App\Filament\Widgets;

use App\Models\Enquiry;
use Filament\Widgets\ChartWidget;

class PieChartEnquiries extends ChartWidget
{
    protected static ?string $heading = 'Enquiries Per Day (Last 7 Days)';
    
    protected static ?int $sort = 2;

    protected function getData(): array
    {
        $data = $this->getEnquiriesPerDay();
        
        return [
            'datasets' => [
                [
                    'label' => 'Enquiries',
                    'data' => $data['data'],
                    'backgroundColor' => 'rgba(59, 130, 246, 0.5)',
                    'borderColor' => 'rgb(59, 130, 246)',
                ],
            ],
            'labels' => $data['labels'],
        ];
    }

    protected function getType(): string
    {
        return 'line'; // or 'bar', 'pie', 'doughnut'
    }
    
    private function getEnquiriesPerDay(): array
    {
        $days = collect();
        $data = [];
        $labels = [];
        
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $count = Enquiry::whereDate('created_at', $date)->count();
            
            $labels[] = $date->format('M d');
            $data[] = $count;
        }
        
        return [
            'labels' => $labels,
            'data' => $data,
        ];
    }
}