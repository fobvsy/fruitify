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
    public function test_the_application_serves_home_and_public_pages(): void
    {
        $this->get('/')->assertOk();
        $this->get(route('home'))->assertOk();
        $this->get(route('products.index'))->assertOk();
        $this->get(route('fruits.index'))->assertOk();
        $this->get(route('articles.index'))->assertOk();
        $this->get(route('about'))->assertOk();
    }
}
