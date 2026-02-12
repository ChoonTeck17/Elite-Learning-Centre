<?php
// app/Filament/Widgets/EnquiryStatsOverview.php

namespace App\Filament\Widgets;

use App\Models\Enquiry;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class EnquiryStatsOverview extends BaseWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        return [
            Stat::make('Total Enquiries', Enquiry::count())
                ->description('All time enquiries')
                ->descriptionIcon('heroicon-m-envelope')
                ->color('success')
                ->chart([7, 3, 4, 5, 6, 3, 5, 3]), // Fake chart data
            
            Stat::make('This Week', Enquiry::where('created_at', '>=', now()->startOfWeek())->count())
                ->description('New enquiries this week')
                ->descriptionIcon('heroicon-m-arrow-trending-up')
                ->color('warning'),
            
            Stat::make('Today', Enquiry::whereDate('created_at', today())->count())
                ->description('Enquiries received today')
                ->descriptionIcon('heroicon-m-calendar')
                ->color('primary'),
            
            Stat::make('Most Popular', $this->getMostPopularSubject())
                ->description('Top subject of interest')
                ->descriptionIcon('heroicon-m-academic-cap')
                ->color('info'),
        ];
    }
    
    private function getMostPopularSubject(): string
    {
        $subject = Enquiry::selectRaw('interest, COUNT(*) as count')
            ->groupBy('interest')
            ->orderByDesc('count')
            ->first();
            
        return $subject ? $subject->interest ?? 'N/A' : 'N/A';
    }
}