<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SessionProgramWrite extends Model
{
    protected $table = 'sessions_program';

    protected $fillable = [
        'user_id',
        'program_id',
        'status_id',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'program_id' => 'integer',
            'status_id' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
