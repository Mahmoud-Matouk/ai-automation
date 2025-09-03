<?php

namespace App\Http\Middleware;

use Closure;
use App\Enums\EventType;
use Illuminate\Http\Request;
use App\Services\TrackEventService;
use Symfony\Component\HttpFoundation\Response;

class SetTracking
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if ($this->isTrackablePath($request->path())) {
            $utmParams = ['utm_source', 'utm_medium', 'utm_campaign', 'utm_term', 'utm_content'];

            foreach ($utmParams as $param) {
                $value = $request->query($param);

                if ($value && $value !== '') {
                    $request->session()->put($param, $value);
                }
            }

            $promo = $request->query('promo');

            if ($promo && $promo !== '') {
                $request->session()->put('promo', $promo);
            }

            if ($request->route()->parameter('promo') && $request->route()->parameter('promo') !== '') {
                $promo = $request->route()->parameter('promo');

                $request->session()->put('promo', $promo);
            }

            $request->session()->save();

            TrackEventService::make($request, EventType::View)
                ->setAction('page_view')
                ->send();
        }

        return $next($request);
    }

    private function isTrackablePath(string $path): bool
    {
        return $path !== 'livewire/update';
    }
}
