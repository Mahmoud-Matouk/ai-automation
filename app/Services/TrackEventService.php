<?php

namespace App\Services;

use Exception;
use App\Models\Visitor;
use App\Enums\EventType;
use Illuminate\Support\Str;
use Jenssegers\Agent\Agent;
use Illuminate\Http\Request;
use App\Jobs\CreateVisitorEvent;

class TrackEventService
{
    protected string $path;

    protected ?string $action = null;

    protected array $metadata = [];

    protected array $data = [];

    public function __construct(
        protected Request $request,
        protected EventType|string $type,
    ) {
        if (is_string($this->type)) {
            try {
                $this->type = EventType::from($this->type);
            } catch (Exception) {
                $this->type = EventType::Event;
            }
        }

        $this->path = $this->request->path();
    }

    public static function make(
        Request $request,
        EventType|string $type
    ): self {
        return new self($request, $type);
    }

    public function setPath(string $path): self
    {
        $this->path = $path;

        return $this;
    }

    public function setAction(string $action): self
    {
        $this->action = $action;

        return $this;
    }

    public function with(array $metadata): self
    {
        $this->metadata = $metadata;

        return $this;
    }

    public function send(): array
    {
        $utmValues = [
            'utm_source' => $this->request->session()->get('utm_source'),
            'utm_medium' => $this->request->session()->get('utm_medium'),
            'utm_campaign' => $this->request->session()->get('utm_campaign'),
            'utm_term' => $this->request->session()->get('utm_term'),
            'utm_content' => $this->request->session()->get('utm_content'),
            'promo' => $this->request->session()->get('promo'),
        ];

        $userAgent = $this->request->userAgent();
        $agent = new Agent;
        $agent->setUserAgent($userAgent);
        $agent->setHttpHeaders($this->request->headers->all());

        $ip = $this->request->ip();
        $device = $agent->device();
        $platform = $agent->platform();
        $browser = $agent->browser();
        $isMobile = $agent->isMobile();

        $visitor = null;

        $vulid = $this->request->session()->get('vulid');

        if ($vulid && Str::isUlid($vulid)) {
            $visitor = Visitor::find($vulid);

            if ($visitor?->user_id) {
                if (($visitor->user_id !== auth()->id()) || ($visitor->user_id && ! auth()->id())) {
                    $visitor = Visitor::create([
                        'user_id' => auth()->id(),
                        'name' => auth()->user()?->name,
                        'email' => auth()->user()?->email,
                        'mobile' => auth()->user()?->mobile,
                        ...$utmValues,
                    ]);
                }
            }
        }

        $visitor?->update([
            'user_id' => auth()->id(),
            'name' => auth()->user()?->name,
            'email' => auth()->user()?->email,
            'mobile' => auth()->user()?->mobile,
            ...$utmValues,
        ]);

        if (! $visitor) {
            $visitor = Visitor::create([
                'user_id' => auth()->id(),
                'name' => auth()->user()?->name,
                'email' => auth()->user()?->email,
                'mobile' => auth()->user()?->mobile,
                ...$utmValues,
            ]);

            CreateVisitorEvent::dispatch($visitor, [
                'user_id' => auth()->id(),
                'type' => EventType::New,
                'name' => auth()->user()?->name,
                'email' => auth()->user()?->email,
                'mobile' => auth()->user()?->mobile,
                ...$utmValues,
                'user_agent' => Str::limit($userAgent, 255, ''),
                'ip' => $ip,
                'device' => $device,
                'platform' => $platform,
                'browser' => $browser,
                'is_mobile' => $isMobile,

                'path' => $this->path,
                'action' => 'first_visit',
                'metadata' => $this->metadata,
            ]);
        }

        $this->request->session()->put('vulid', $visitor->id);

        $this->data = [
            'id' => Str::ulid(),
            'type' => $this->type,
            'user_id' => auth()->id(),
            ...$utmValues,
            'user_agent' => Str::limit($userAgent, 255, ''),
            'ip' => $ip,
            'device' => $device,
            'platform' => $platform,
            'browser' => $browser,
            'is_mobile' => $isMobile,

            'path' => $this->path,
            'action' => $this->action,
            'metadata' => $this->metadata,
        ];

        $this->data['created_at'] = now();

        CreateVisitorEvent::dispatch($visitor, $this->data);

        $this->data['event'] = $this->data['type'];

        return $this->data;
    }
}
