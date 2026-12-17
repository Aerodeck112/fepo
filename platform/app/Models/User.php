<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    /** Role => list of permissions. "*" grants everything. */
    public const ROLES = [
        'admin' => ['*'],
        'marketing' => ['dashboard', 'content', 'media', 'seo', 'translations', 'ai.knowledge', 'quotes.view', 'crm.view', 'crm.reports'],
        'engineer' => ['dashboard', 'quotes.view', 'quotes.manage', 'quotes.files', 'claims', 'technical', 'offers.view', 'offers.edit', 'offers.approve_tech', 'crm.view', 'crm.manage'],
        'sales' => ['dashboard', 'quotes.view', 'quotes.manage', 'quotes.export', 'quotes.files', 'routing', 'offers.view', 'offers.edit', 'offers.approve_sales', 'offers.send', 'rates.manage', 'prospecting', 'crm.view', 'crm.manage', 'crm.reports'],
        'viewer' => ['dashboard', 'quotes.view', 'offers.view', 'crm.view'],
    ];

    public const ROLE_LABELS = [
        'admin' => 'Administrator',
        'marketing' => 'Marketing / Traduceri',
        'engineer' => 'Inginer',
        'sales' => 'Vânzări',
        'viewer' => 'Doar vizualizare',
    ];

    protected $fillable = ['name', 'email', 'password', 'role', 'is_active', 'company_scope', 'locale'];

    protected $hidden = ['password', 'remember_token', 'two_factor_secret', 'two_factor_recovery_codes'];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'is_active' => 'boolean',
            'company_scope' => 'array',
            'two_factor_secret' => 'encrypted',
            'two_factor_recovery_codes' => 'encrypted:array',
            'two_factor_confirmed_at' => 'datetime',
            'last_login_at' => 'datetime',
            'password_changed_at' => 'datetime',
        ];
    }

    public function can_($permission): bool
    {
        if (! $this->is_active) {
            return false;
        }
        $perms = self::ROLES[$this->role] ?? [];

        return in_array('*', $perms, true) || in_array($permission, $perms, true);
    }

    /** Companiile pe care utilizatorul le poate vedea; null = toate. Administratorul vede tot. */
    public function companyIds(): ?array
    {
        return $this->isAdmin() || empty($this->company_scope) ? null : array_map('intval', $this->company_scope);
    }

    public function canSeeCompany(?int $companyId): bool
    {
        $ids = $this->companyIds();

        return $ids === null || ($companyId !== null && in_array($companyId, $ids, true));
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function hasTwoFactor(): bool
    {
        return $this->two_factor_secret !== null && $this->two_factor_confirmed_at !== null;
    }

    public function roleLabel(): string
    {
        return self::ROLE_LABELS[$this->role] ?? $this->role;
    }
}
