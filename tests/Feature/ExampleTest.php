<?php

namespace Tests\Feature;

// use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        // Aplikasi mengarahkan '/' ke dashboard yang diproteksi auth,
        // jadi untuk guest akan redirect ke halaman login.
        $response = $this->get('/');

        $response->assertStatus(302);
    }
}
