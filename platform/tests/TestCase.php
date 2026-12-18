<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    /**
     * Toate testele pornesc de la baza de date instalată de FepoSeeder. RefreshDatabase migrează o singură dată pe proces,
     * așa că o clasă fără seed rulată prima ar lăsa restul claselor fără conținut.
     */
    protected $seed = true;
}
