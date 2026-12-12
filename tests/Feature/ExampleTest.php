<?php

declare(strict_types=1);

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_the_home_page_redirects_to_the_board(): void
    {
        $this->get('/')->assertRedirect('/applications');
    }
}
