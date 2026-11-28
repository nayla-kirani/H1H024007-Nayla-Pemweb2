<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_the_api_returns_a_successful_response(): void
    {
        $response = $this->getJson('/api/status');

        $response->assertStatus(200);
    }
}