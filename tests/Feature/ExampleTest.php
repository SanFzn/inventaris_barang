<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_root_and_login_pages_are_available()
    {
        $this->get('/')->assertOk();
        $this->get('/login')->assertOk();
    }
}
