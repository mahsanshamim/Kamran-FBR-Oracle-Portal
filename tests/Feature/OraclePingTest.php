<?php

namespace Tests\Feature;

use Tests\TestCase;

class OraclePingTest extends TestCase
{
    public function test_oracle_ping_route_returns_status_payload(): void
    {
        $response = $this->get('/oracle/ping');

        $response->assertOk();
        $response->assertJsonStructure([
            'ok',
            'message',
            'error',
        ]);
    }
}
