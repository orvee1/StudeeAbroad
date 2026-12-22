<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Country extends Model
{
    use HasFactory, SoftDeletes;

    protected $guarded = [];

    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer',
        'study_guide_content' => 'array',
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function states()
    {
        return $this->hasMany(State::class, 'country_id');
    }

    public function universities()
    {
        return $this->hasMany(University::class, 'country_id');
    }

    public function guideReview()
    {
        return $this->hasOne(ContentReview::class, 'content_key', 'id')->where('content_type', 'destination');
    }
}
