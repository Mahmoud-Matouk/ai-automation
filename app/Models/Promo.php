<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Promo extends Model
{
    use HasFactory;
    use HasUlids;
    use SoftDeletes;

    protected static function booted(): void
    {
        static::creating(function (self $model) {
            if (! $model->creator_id) {
                $model->creator_id = auth()->id();
            }
        });
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function events(): HasMany
    {
        return $this->hasMany(Event::class, 'promo', 'code');
    }

    public function visitors(): HasMany
    {
        return $this->hasMany(Visitor::class, 'promo', 'code');
    }

    public function getLink(): string
    {
        return url('p/'.$this->code);
    }
}
