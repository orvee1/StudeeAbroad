<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContentReview extends Model
{
    protected $fillable = [
        'content_type', 'content_key', 'source_url', 'reviewed_at', 'review_due_at', 'notes', 'reviewed_by',
    ];

    protected $casts = [
        'reviewed_at' => 'date',
        'review_due_at' => 'date',
    ];

    public function reviewer()
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function scopeForContent($query, string $type, string|int $key)
    {
        return $query->where('content_type', $type)->where('content_key', (string) $key);
    }
}
