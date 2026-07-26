<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\DB;
use Mockery;
use RuntimeException;
use Tests\TestCase;

class HealthPageTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        config(['health.token' => 'test-token']);
    }

    public function test_the_page_is_shown_with_a_valid_token(): void
    {
        $response = $this->get('/health?token=test-token');

        $response->assertStatus(200);
        $response->assertSee('سالم');
    }

    public function test_an_invalid_token_is_not_found(): void
    {
        $response = $this->get('/health?token=wrong-token');

        $response->assertStatus(404);
        $response->assertDontSee('وضعیت سلامت سیستم', false);
    }

    public function test_a_missing_token_is_not_found(): void
    {
        $response = $this->get('/health');

        $response->assertStatus(404);
    }

    public function test_the_page_is_not_found_when_no_token_is_configured(): void
    {
        config(['health.token' => null]);

        $response = $this->get('/health?token=test-token');

        $response->assertStatus(404);
    }

    public function test_a_database_failure_returns_the_page_with_a_503(): void
    {
        DB::shouldReceive('connection')->andThrow(new RuntimeException('could not connect'));

        $response = $this->get('/health?token=test-token');

        $response->assertStatus(503);
        $response->assertSee('خطا');
        $response->assertSee('وضعیت سلامت سیستم');
    }

    public function test_the_database_response_time_is_shown(): void
    {
        $response = $this->get('/health?token=test-token');

        $response->assertStatus(200);
        $response->assertSee('میلی‌ثانیه');
    }

    public function test_the_local_environment_is_labelled_in_persian(): void
    {
        config(['app.env' => 'local']);

        $response = $this->get('/health?token=test-token');

        $response->assertStatus(200);
        $response->assertSee('توسعه');
    }

    public function test_an_unknown_environment_is_shown_verbatim(): void
    {
        config(['app.env' => 'sandbox']);

        $response = $this->get('/health?token=test-token');

        $response->assertStatus(200);
        $response->assertSee('sandbox');
    }

    public function test_the_error_detail_is_hidden_when_debug_is_off(): void
    {
        config(['app.debug' => false]);
        DB::shouldReceive('connection')->andThrow(new RuntimeException('secret connection detail'));

        $response = $this->get('/health?token=test-token');

        $response->assertStatus(503);
        $response->assertDontSee('secret connection detail');
    }

    public function test_the_error_detail_is_shown_when_debug_is_on(): void
    {
        config(['app.debug' => true]);
        DB::shouldReceive('connection')->andThrow(new RuntimeException('visible connection detail'));

        $response = $this->get('/health?token=test-token');

        $response->assertStatus(503);
        $response->assertSee('visible connection detail');
    }

    protected function tearDown(): void
    {
        Mockery::close();

        parent::tearDown();
    }
}
