<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_root_renders_landing_page_and_login_screen_renders(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Skills Hut HRM')
            ->assertSee(route('admin.login'), false);

        $this->get(route('admin.login'))
            ->assertOk()
            ->assertSee('Skills Hut HRM');
    }
}
