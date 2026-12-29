<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    /**
     * A basic test example.
     */
    public function test_the_application_redirects_home_to_catalog(): void
    {
        $response = $this->get('/');

        $response->assertRedirect(route('products.index'));
        $this->get(route('products.index'))->assertOk();
    }
}
