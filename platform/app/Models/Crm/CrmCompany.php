<?php

namespace App\Models\Crm;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class CrmCompany extends Model
{
    use IsCrmSubject;

    protected $table = 'crm_companies';

    protected $guarded = ['id'];

    public function owner()
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function contacts()
    {
        return $this->hasMany(CrmContact::class, 'company_id')->orderBy('name');
    }

    public function leads()
    {
        return $this->hasMany(CrmLead::class, 'company_id')->latest();
    }

    public function opportunities()
    {
        return $this->hasMany(CrmOpportunity::class, 'company_id')->latest();
    }

    public function projects()
    {
        return $this->hasMany(CrmProject::class, 'company_id')->latest();
    }
}
