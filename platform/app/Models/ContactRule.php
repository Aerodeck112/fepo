<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContactRule extends Model
{
    protected $table = 'contact_rules';

    protected $guarded = ['id'];

    protected $casts = ['allowed' => 'boolean', 'is_active' => 'boolean', 'reviewed_at' => 'datetime'];

    public const TYPES = ['departament' => 'Adresă de departament', 'general' => 'Adresă generală a firmei', 'persoana' => 'Adresă nominală'];

    public function reviewer()
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }
}
