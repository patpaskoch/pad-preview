<?php

namespace Tests\Feature;

use Tests\TestCase;

class NoindexTest extends TestCase
{
    public function test_startseite_ist_fuer_suchmaschinen_gesperrt(): void
    {
        $this->get('/')->assertOk()->assertSee('<meta name="robots" content="noindex, nofollow">', false);
    }

    public function test_datenschutzseite_ist_fuer_suchmaschinen_gesperrt(): void
    {
        $this->get('/privacy')->assertOk()->assertSee('<meta name="robots" content="noindex, nofollow">', false);
    }
}
