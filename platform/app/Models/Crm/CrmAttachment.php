<?php

namespace App\Models\Crm;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;

/** Fișier privat (storage/app/private/crm/…), descărcat doar prin controlerul autorizat. */
class CrmAttachment extends Model
{
    use HasCrmSubject;

    protected $table = 'crm_attachments';

    protected $guarded = ['id'];

    public function uploader()
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    public function absolutePath(): string
    {
        return storage_path('app/private/'.$this->path);
    }
}
