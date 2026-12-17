<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Link extends Model
{

    protected $fillable = [
        'original_url',
        'short_code',
        'user_id',
    ];

    
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

}
