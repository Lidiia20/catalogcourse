<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    use HasFactory;

    protected $fillable = [
        'topic_id',
        'language_id',
        'created_by_id',
        'title',
        'description',
        'short_description',
        'price',
        'discount_rate',
        'thumbnail_url',
        'level'
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'discount_rate' => 'decimal:2',
    ];

    public function topic()
    {
        return $this->belongsTo(Topic::class);
    }

    public function language()
    {
        return $this->belongsTo(Language::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by_id');
    }

    public function getFinalPriceAttribute()
    {
        return $this->price - ($this->price * $this->discount_rate / 100);
    }
}