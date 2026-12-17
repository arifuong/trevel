<?php

namespace Tests;

use App\Services\BetterAuthClient;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Tests\Support\InMemoryBetterAuthClient;

abstract class TestCase extends BaseTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        // Feature tests must never talk to the real Better Auth sidecar.
        $this->app->instance(BetterAuthClient::class, new InMemoryBetterAuthClient());
    }
}
