<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_root_redirects_directly_to_login_page(): void
    {
        $response = $this->get('/');

        $response->assertRedirect('/login');
    }
}
