<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        // Akses halaman utama
        $response = $this->get('/');

        // Karena halaman utama redirect ke /login, kita ubah pengecekannya
        $response->assertRedirect('/login');
    }
}
