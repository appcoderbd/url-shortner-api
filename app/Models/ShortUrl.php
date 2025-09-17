<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ShortUrl extends Model
{
    //
    protected $fillable = [
        'user_id',
        'original_url',
        'short_code',
        'click_count',
    ];


    protected $casts = [
        'click_count' => 'integer',
    ];

    // Relationship with User
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
