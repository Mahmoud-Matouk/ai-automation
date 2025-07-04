<?php

namespace App\Models;

use App\Enums\LeadStatus;
use App\Traits\GlobalActions;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Lead extends Model
{
    use HasFactory,HasUlids,LeadActions,
    SoftDeletes, GlobalActions;

    protected function casts(): array
    {
        return [
            'status' => LeadStatus::class,
            'followed_at' => 'datetime',
            'deadline_at' => 'datetime',
            'done_at' => 'datetime',
            'closed_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::created(function (Lead $lead) {
            $lead->actions()->create([
                'to_status' => LeadStatus::New,
                'comment' => __('app.status.lead_created'),
                'agent_id' => $lead->customer?->id,
            ]);
        });
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    // public function course(): BelongsTo
    // {
    //     return $this->belongsTo(Course::class);
    // }

    public function agent(): BelongsTo
    {
        return $this->belongsTo(User::class, 'agent_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'creator_id');
    }

    public function actions(): HasMany
    {
        return $this->hasMany(LeadAction::class);
    }

    public function country()
    {
        return $this->belongsTo(Country::class);
    }
}
