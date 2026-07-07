<?php

namespace Tests\Feature;

use Tests\TestCase;

class HiddenItemCommandTest extends TestCase
{
    public function test_it_outputs_probable_coordinates(): void
    {
        $this->artisan('game:hidden-item')
            ->expectsOutput('Hidden Item Game')
            ->expectsOutputToContain('(5, 4)')
            ->expectsOutputToContain('(3, 6)')
            ->expectsOutputToContain('(4, 6)')
            ->expectsOutputToContain('(5, 6)')
            ->expectsOutputToContain('(3, 7)')
            ->assertExitCode(0);
    }

    public function test_it_can_check_a_specific_path(): void
    {
        $this->artisan('game:hidden-item --north=1 --east=2 --south=1')
            ->expectsOutputToContain('(5, 4)')
            ->assertExitCode(0);
    }
}
