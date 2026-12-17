<?php

namespace App\Models\Crm;

/** Registrul tipurilor de înregistrări CRM folosite ca subiect polimorfic (cheie scurtă => model). */
final class Concerns
{
    public const SUBJECTS = [
        'company' => CrmCompany::class,
        'contact' => CrmContact::class,
        'lead' => CrmLead::class,
        'opportunity' => CrmOpportunity::class,
        'project' => CrmProject::class,
    ];

    public const SUBJECT_LABELS = [
        'company' => 'Companie',
        'contact' => 'Contact',
        'lead' => 'Lead',
        'opportunity' => 'Oportunitate',
        'project' => 'Proiect',
    ];

    public const PRIORITIES = [
        'scazuta' => 'Scăzută',
        'normala' => 'Normală',
        'ridicata' => 'Ridicată',
        'urgenta' => 'Urgentă',
    ];

    public const CURRENCIES = ['EUR', 'RON', 'USD'];

    public static function find(?string $type, $id): ?\Illuminate\Database\Eloquent\Model
    {
        $class = self::SUBJECTS[$type] ?? null;

        return $class && $id ? $class::find((int) $id) : null;
    }
}
