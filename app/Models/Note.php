<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Note extends Model
{
    protected $fillable = [
        'title', 'content', 'created_by', 'assigned_to', 'status',
        'progress', 'priority', 'due_date', 'completed_at',
    ];

    protected function casts(): array
    {
        return [
            'progress' => 'integer',
            'due_date' => 'date',
            'completed_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (Note $note): void {
            $progress = max(0, min(100, (int) $note->progress));

            if ($note->status === 'done' || $progress === 100) {
                $note->status = 'done';
                $note->progress = 100;
                $note->completed_at ??= now();
            } elseif ($note->status === 'in_progress' || $progress > 0) {
                $note->status = 'in_progress';
                $note->progress = $progress;
                $note->completed_at = null;
            } else {
                $note->status = 'pending';
                $note->progress = 0;
                $note->completed_at = null;
            }
        });
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function getIsOverdueAttribute(): bool
    {
        return $this->status !== 'done'
            && $this->due_date !== null
            && $this->due_date->isBefore(today());
    }
}
