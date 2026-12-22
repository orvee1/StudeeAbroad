<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    public const TYPES = [
        'seminar' => 'Seminar',
        'university_visit' => 'University visit',
        'webinar' => 'Webinar',
        'fair' => 'Study fair',
        'other' => 'Other',
    ];

    protected $fillable = [
        'title', 'slug', 'event_type', 'summary', 'description', 'starts_at',
        'ends_at', 'registration_deadline', 'venue', 'image_path', 'recap_url',
        'recording_url', 'capacity', 'is_published', 'created_by',
    ];

    protected $casts = [
        'starts_at' => 'datetime',
        'ends_at' => 'datetime',
        'registration_deadline' => 'datetime',
        'capacity' => 'integer',
        'is_published' => 'boolean',
    ];

    public function registrations()
    {
        return $this->hasMany(EventRegistration::class);
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    public function registrationCount(): int
    {
        if (isset($this->registered_count)) {
            return (int) $this->registered_count;
        }

        return $this->registrations()->where('status', 'registered')->count();
    }

    public function registrationIsOpen(): bool
    {
        return $this->is_published
            && $this->starts_at?->isFuture()
            && (! $this->registration_deadline || $this->registration_deadline->isFuture())
            && (! $this->capacity || $this->registrationCount() < $this->capacity);
    }

    public function getEventTypeLabelAttribute(): string
    {
        return self::TYPES[$this->event_type] ?? self::TYPES['other'];
    }
}
