<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Campaign extends Model
{
    protected $table = 'campaigns';

    protected $guarded = ['id'];

    protected $casts = ['approved_at' => 'datetime'];

    public const STATUSES = ['ciorna' => 'Ciornă', 'aprobata' => 'Aprobată', 'oprita' => 'Oprită', 'incheiata' => 'Încheiată'];

    public function messages()
    {
        return $this->hasMany(CampaignMessage::class);
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }
}
