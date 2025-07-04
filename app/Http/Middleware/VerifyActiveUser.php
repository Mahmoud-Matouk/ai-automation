<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Filament\Facades\Filament;
use Filament\Notifications\Notification;
use Symfony\Component\HttpFoundation\Response;

class VerifyActiveUser
{
    public function handle(Request $request, Closure $next): Response
    {
        if (auth()->check() && ! auth()->user()->active) {
            auth()->logout();

            Notification::make()
                ->title('Your account has been disabled')
                ->danger()
                ->send();

            return redirect(Filament::getLoginUrl());
        }

        return $next($request);
    }
}
