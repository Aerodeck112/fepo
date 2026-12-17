<?php

namespace App\Models\Crm;

use Illuminate\Database\Eloquent\Model;

class CrmContact extends Model
{
    use IsCrmSubject;

    protected $table = 'crm_contacts';

    protected $guarded = ['id'];

    public function company()
    {
        return $this->belongsTo(CrmCompany::class, 'company_id');
    }

    public function leads()
    {
        return $this->hasMany(CrmLead::class, 'contact_id')->latest();
    }

    public function opportunities()
    {
        return $this->hasMany(CrmOpportunity::class, 'contact_id')->latest();
    }
}
