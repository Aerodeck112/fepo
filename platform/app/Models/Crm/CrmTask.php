<?php

namespace App\Models\Crm;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class CrmTask extends Model
{
    use HasCrmSubject;

    protected $table = 'crm_tasks';

    protected $guarded = ['id'];

    protected $casts = ['due_at' => 'datetime', 'done_at' => 'datetime'];

    public function assignee()
    {
        return $this->belongsTo(User::class, 'assignee_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function scopeOpen($q)
    {
        return $q->whereNull('done_at');
    }

    public function isOverdue(): bool
    {
        return $this->done_at === null && $this->due_at !== null && $this->due_at->isPast();
    }

    public function priorityLabel(): string
    {
        return Concerns::PRIORITIES[$this->priority] ?? $this->priority;
    }
}
