<?php

namespace App\Models\Crm;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;

/** Note, comunicare (apel / email / întâlnire), comentarii interne și istoricul etapelor. */
class CrmActivity extends Model
{
    use HasCrmSubject;

    protected $table = 'crm_activities';

    protected $guarded = ['id'];

    protected $casts = ['meta' => 'array', 'happened_at' => 'datetime'];

    public const TYPES = [
        'nota' => 'Notă internă',
        'apel' => 'Apel telefonic',
        'email' => 'Email',
        'intalnire' => 'Întâlnire',
        'schimbare_etapa' => 'Schimbare de etapă',
        'sistem' => 'Sistem',
    ];

    /** Tipurile pe care le poate adăuga un utilizator. */
    public const MANUAL = ['nota', 'apel', 'email', 'intalnire'];

    /** Tipurile care contează ca prim răspuns către client. */
    public const CONTACT = ['apel', 'email', 'intalnire'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function typeLabel(): string
    {
        return self::TYPES[$this->type] ?? $this->type;
    }
}
