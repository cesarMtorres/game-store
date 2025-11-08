<?php

declare(strict_types=1);

namespace Tests;

use Faker\Factory as Faker;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Support\Facades\Artisan;

abstract class TestCase extends BaseTestCase
{
    use CreatesApplication, RefreshDatabase;

    protected $faker;

    protected function setUp(): void
    {
        parent::setUp();
        $this->faker = Faker::create();
        Artisan::call('migrate'); // run the migrations
    }

    // rollback migrations
    protected function tearDown(): void
    {
        Artisan::call('migrate::rollback');
        parent::tearDown();
    }
}
