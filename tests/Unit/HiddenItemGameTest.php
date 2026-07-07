<?php

namespace Tests\Unit;

use App\Support\HiddenItemGame;
use PHPUnit\Framework\TestCase;

class HiddenItemGameTest extends TestCase
{
    public function test_it_lists_probable_item_coordinates_for_all_valid_paths(): void
    {
        $game = new HiddenItemGame();

        $coordinates = array_map(
            fn (array $location): string => $location['coordinate'],
            $game->probableItemLocations(),
        );

        self::assertSame([
            '(5, 4)',
            '(3, 6)',
            '(4, 6)',
            '(5, 6)',
            '(3, 7)',
        ], $coordinates);
    }

    public function test_it_returns_one_coordinate_for_a_valid_requested_path(): void
    {
        $game = new HiddenItemGame();

        self::assertSame([
            [
                'coordinate' => '(5, 4)',
                'row' => 5,
                'column' => 4,
                'north' => 1,
                'east' => 2,
                'south' => 1,
            ],
        ], $game->probableItemLocations(north: 1, east: 2, south: 1));
    }

    public function test_it_returns_no_coordinates_when_the_requested_path_hits_an_obstacle(): void
    {
        $game = new HiddenItemGame();

        self::assertSame([], $game->probableItemLocations(north: 3, east: 1, south: 1));
    }
}
