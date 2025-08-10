<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Task extends Model
{
    // Campos que podem ser atribuídos em massa (mass assignment)
    protected $fillable = [
        'title',
        'notes',
        'completed',
        'due_at'
    ];

    // Conversões automáticas de tipos
    protected $casts = [
        'completed' => 'boolean',
        'due_at'    => 'datetime',
    ];

    // Relação com User
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
