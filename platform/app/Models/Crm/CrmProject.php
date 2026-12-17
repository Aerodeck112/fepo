<?php

namespace App\Models\Crm;

use Illuminate\Database\Eloquent\Model;

class CrmProject extends Model
{
    use IsCrmSubject;

    protected $table = 'crm_projects';

    protected $guarded = ['id'];

    protected $casts = ['start_date' => 'date', 'end_date' => 'date'];

    public const STATUSES = [
        'planificat' => 'Planificat',
        'activ' => 'Activ',
        'suspendat' => 'Suspendat',
        'finalizat' => 'Finalizat',
        'anulat' => 'Anulat',
    ];

    public const ACTIVE = ['planificat', 'activ', 'suspendat'];

    public function opportunity()
    {
        return $this->belongsTo(CrmOpportunity::class, 'opportunity_id');
    }

    public function company()
    {
        return $this->belongsTo(CrmCompany::class, 'company_id');
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }
}
