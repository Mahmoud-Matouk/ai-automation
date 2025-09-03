<?php

namespace App\Jobs;

use App\Models\Visitor;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;

class CreateVisitorEvent implements ShouldQueue
{
    use Dispatchable, SerializesModels;

    public function __construct(protected Visitor $visitor, protected array $data) {}

    public function handle(): void
    {
        $geoData = [];

        if (isset($this->data['ip'])) {
            $geoip = geoip($this->data['ip']);

            if (! $geoip['default'] && isset($geoip['city'])) {
                $geoData = [
                    'city' => $geoip['city'] ?? null,
                    'region' => $geoip['state_name'] ?? null,
                    'country_code' => $geoip['country_code'] ?? null,
                    'country' => $geoip['country'] ?? null,
                    'timezone' => $geoip['timezone'] ?? null,
                    'currency' => $geoip['currency'] ?? null,
                    'lat' => $geoip['lat'] ?? null,
                    'lon' => $geoip['lon'] ?? null,
                ];
            }
        }

        $this->visitor->events()->create(array_merge($this->data, $geoData));

        if (isset($geoData['city']) && $geoData['city'] !== $this->visitor->city) {
            $this->visitor->update($geoData);
        }
    }
}
