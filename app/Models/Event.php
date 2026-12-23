<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id', 'user_id', 'title', 'description', 'speaker',
        'venue', 'event_date', 'start_time', 'end_time', 'capacity',
        'poster', 'media_type', 'media_url',
    ];

    protected $casts = ['event_date' => 'date'];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function registrations()
    {
        return $this->hasMany(Registration::class);
    }
}