<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Modulele moștenite din platforma de grup (prospectare, calculator de oferte) sunt oprite la FEPO.
 */
class ModulesTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): self
    {
        $u = User::forceCreate(['name' => 'Admin Test', 'email' => 'admin@fepo.test', 'password' => bcrypt('x'), 'role' => 'admin', 'is_active' => true,
            'two_factor_secret' => 'JBSWY3DPEHPK3PXP', 'two_factor_confirmed_at' => now()]);

        return $this->withoutVite()->actingAs($u)->withSession(['admin.2fa_passed' => true, 'admin.last_seen' => time(), 'admin.confirmed_at' => time()]);
    }

    public function test_disabled_modules_answer_404_and_are_not_in_the_menu(): void
    {
        $this->assertFalse(config('fepo.modules.prospecting'));
        $this->assertFalse(config('fepo.modules.offers'));
        $admin = $this->admin();
        foreach (['/admin/prospectare', '/admin/campanii', '/admin/tarife', '/admin/oferte'] as $u) {
            $admin->get($u)->assertNotFound();
        }
        $html = $admin->get('/admin')->assertOk()->getContent();
        foreach (['/admin/prospectare', '/admin/campanii', '/admin/tarife', '/admin/oferte'] as $u) {
            $this->assertStringNotContainsString($u.'"', $html, $u);
        }
        $this->assertStringContainsString('/admin/crm', $html);
    }

    public function test_module_can_be_switched_on_from_configuration(): void
    {
        config(['fepo.modules.prospecting' => true]);
        $this->admin()->get('/admin/prospectare')->assertOk();
    }
}
