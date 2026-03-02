<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Fighter extends Model
{
    use HasFactory;
    protected $fillable = [
        'match_id', 'corner', 'name', 'team',
        'country', 'country_flag', 'photo', 'club_logo',
    ];

    public function match(): BelongsTo
    {
        return $this->belongsTo(TaekwondoMatch::class, 'match_id');
    }
}
