<?php

namespace App\Filament\Resources\EventResource\Widgets;

use App\Models\Event;
use Flowframe\Trend\Trend;
use Illuminate\Support\Carbon;
use Flowframe\Trend\TrendValue;
use Filament\Widgets\ChartWidget;

class EventWidget extends ChartWidget
{
    protected static ?string $heading = 'Events';

    protected int|string|array $columnSpan = 'full';

    protected static string $color = 'primary';

    protected static ?string $maxHeight = '250px';

    protected static ?string $pollingInterval = '5s';

    public ?string $filter = '24hours';

    protected function getFilters(): ?array
    {
        return [
            '24hours' => '24 Hours',
            'week' => 'Week',
            'month' => 'Month',
            '3months' => '3 Months',
            'year' => 'Year',
        ];
    }

    protected function getData(): array
    {
        match ($this->filter) {
            '24hours' => $data = Trend::model(Event::class)
                ->between(
                    start: now()->subHours(24),
                    end: now(),
                )
                ->perHour()
                ->count(),

            'week' => $data = Trend::model(Event::class)
                ->between(
                    start: now()->subWeek(),
                    end: now(),
                )
                ->perDay()
                ->count(),

            'month' => $data = Trend::model(Event::class)
                ->between(
                    start: now()->subMonth(),
                    end: now(),
                )
                ->perDay()
                ->count(),

            '3months' => $data = Trend::model(Event::class)
                ->between(
                    start: now()->subMonths(3),
                    end: now(),
                )
                ->perMonth()
                ->count(),

            'year' => $data = Trend::model(Event::class)
                ->between(
                    start: now()->subYear(),
                    end: now(),
                )
                ->perMonth()
                ->count(),
        };

        return [
            'datasets' => [
                [
                    'label' => 'Events',
                    'data' => $data->map(fn (TrendValue $value) => $value->aggregate),
                    'fill' => true,
                    'tension' => 0.3,
                    'borderCapStyle' => 'butt',
                    'pointBackgroundColor' => '#fff',
                    'borderColor' => 'rgb(75, 192, 192)',
                    'pointBorderColor' => 'rgb(75, 192, 192)',
                    'backgroundColor' => 'rgba(75, 192, 192, 0.2)',
                ],
            ],
            'labels' => $data->map(
                fn (TrendValue $value) => Carbon::parse($value->date)
                    ->format($this->getFilterLabel($this->filter))
            ),
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }

    protected function getFilterLabel(string $filter): string
    {
        return match ($filter) {
            '24hours' => 'H:i',
            'week' => 'D',
            'month' => 'D',
            '3months' => 'M',
            'year' => 'M',
        };
    }
}
