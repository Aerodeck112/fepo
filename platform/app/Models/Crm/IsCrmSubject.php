<?php

namespace App\Models\Crm;

/** Înregistrare CRM care poate avea activități, sarcini și atașamente. */
trait IsCrmSubject
{
    public function activities()
    {
        return $this->morphMany(CrmActivity::class, 'subject')->orderByDesc('happened_at')->orderByDesc('id');
    }

    public function tasks()
    {
        return $this->morphMany(CrmTask::class, 'subject')->orderByRaw('done_at is not null')->orderBy('due_at');
    }

    public function attachments()
    {
        return $this->morphMany(CrmAttachment::class, 'subject')->latest();
    }

    public function log(string $type, ?string $body, array $meta = [], ?int $userId = null): CrmActivity
    {
        return $this->activities()->create([
            'type' => $type, 'body' => $body, 'meta' => $meta ?: null,
            'user_id' => $userId ?? auth()->id(), 'happened_at' => now(),
        ]);
    }

    public function crmKey(): string
    {
        return (string) array_search(static::class, Concerns::SUBJECTS, true);
    }

    public function crmUrl(): string
    {
        return route('admin.crm.'.['company' => 'companies', 'contact' => 'contacts', 'lead' => 'leads', 'opportunity' => 'opportunities', 'project' => 'projects'][$this->crmKey()].'.show', $this, false);
    }

    public function crmLabel(): string
    {
        return (string) ($this->title ?? $this->name ?? ('#'.$this->getKey()));
    }
}
