<?php

namespace App\Providers;

use Filament\Tables\Table;
use Filament\Facades\Filament;
use Filament\Support\Colors\Color;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\ServiceProvider;
use App\Http\Responses\RegisterResponse;
use Filament\Support\Facades\FilamentColor;
use Filament\Http\Responses\Auth\Contracts\RegistrationResponse;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(
            RegistrationResponse::class,
            RegisterResponse::class
        );
    }

    public function boot(): void
    {
        Model::unguard();
        Paginator::useTailwind();
        Schema::defaultStringLength(length: 191);

        if (! Filament::isServing()) {
            FilamentColor::register([
                'primary' => Color::Neutral,
                'gray' => Color::Slate,
                'secondary' => Color::Zinc,
                'success' => Color::Green,
                'danger' => Color::Red,
                'warning' => Color::Yellow,
                'info' => Color::Blue,
                'light' => Color::Gray,
            ]);
        }

        Table::configureUsing(function (Table $table): void {
            $table
                ->striped()
                // ->deferLoading()
                ->poll('20s')
                ->persistFiltersInSession();
        });
    }
}
