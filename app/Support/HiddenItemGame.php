<?php

namespace App\Support;

class HiddenItemGame
{
    /**
     * @var list<string>
     */
    private const GRID = [
        '########',
        '#......#',
        '#.###..#',
        '#...#.##',
        '#X#....#',
        '########',
    ];

    /**
     * @return list<string>
     */
    public function grid(): array
    {
        return self::GRID;
    }

    /**
     * Entry point to find probable item locations based on the provided steps.
     * If all three steps are provided, it will return the specific location for that path.
     * @return list<array{coordinate: string, row: int, column: int, north: int, east: int, south: int}>
     */
    public function probableItemLocations(?int $north = null, ?int $east = null, ?int $south = null): array
    {
        // If all three steps are provided, find the specific location for that path.
        if ($north !== null && $east !== null && $south !== null) {
            $location = $this->locationForPath($north, $east, $south);

            return $location === null ? [] : [$location];
        }

        $locations = [];
        /**
         * Find the starting position of the player in the grid, marked by 'X'.
         * In this case should be at (4, 1) in the grid.
         */
        $start = $this->startPosition();

        for ($northSteps = 1;; $northSteps++) {
            // First: Moving north, row delta is -1 means moving north
            $afterNorth = $this->move($start, -1, 0, $northSteps);

            // If moving north is blocked, end reached, break the loop.
            if ($afterNorth === null) {
                break;
            }

            for ($eastSteps = 1;; $eastSteps++) {
                // Second: Moving east, column delta is +1 means moving east
                $afterEast = $this->move($afterNorth, 0, 1, $eastSteps);

                // If moving east is blocked, end reached, break the loop.
                if ($afterEast === null) {
                    break;
                }

                for ($southSteps = 1;; $southSteps++) {
                    // Third: Moving south, row delta is +1 means moving south
                    $afterSouth = $this->move($afterEast, 1, 0, $southSteps);

                    // If moving south is blocked, end reached, break the loop.
                    if ($afterSouth === null) {
                        break;
                    }

                    // If the final position not blocked, add the location as probable item location
                    if ($this->isClearPath($afterSouth['row'], $afterSouth['column'])) {
                        $locations[] = $this->formatLocation($afterSouth, $northSteps, $eastSteps, $southSteps);
                    }
                }
            }
        }

        return $locations;
    }

    /**
     * Move pointer in the grid based on the provided deltas and steps.
     * Extra info:
     * Positive row delta moves down, negative moves up.
     * Positive column delta moves right, negative moves left.
     * @return array{row: int, column: int}|null
     */
    private function move(array $position, int $rowDelta, int $columnDelta, int $steps): ?array
    {
        $row = $position['row'];
        $column = $position['column'];

        for ($step = 1; $step <= $steps; $step++) {
            $row += $rowDelta;
            $column += $columnDelta;

            // If blocked path found, return null
            if (! $this->isTraversable($row, $column)) {
                return null;
            }
        }

        // Otherwise, return the new position after moving the specified steps
        return [
            'row' => $row,
            'column' => $column,
        ];
    }

    /**
     * @return array{coordinate: string, row: int, column: int, north: int, east: int, south: int}|null
     */
    private function locationForPath(int $north, int $east, int $south): ?array
    {
        // First: Move north from the starting position
        $afterNorth = $this->move($this->startPosition(), -1, 0, $north);

        // If moving north is blocked, return null
        if ($afterNorth === null) {
            return null;
        }

        // Second: Move east from the new position after moving north
        $afterEast = $this->move($afterNorth, 0, 1, $east);

        // If moving east is blocked, return null
        if ($afterEast === null) {
            return null;
        }

        // Third: Move south from the new position after moving east
        $afterSouth = $this->move($afterEast, 1, 0, $south);

        // If moving south is blocked or the final position is not clear, return null
        if ($afterSouth === null || ! $this->isClearPath($afterSouth['row'], $afterSouth['column'])) {
            return null;
        }

        return $this->formatLocation($afterSouth, $north, $east, $south);
    }

    /**
     * @return array{coordinate: string, row: int, column: int, north: int, east: int, south: int}
     */
    private function formatLocation(array $position, int $north, int $east, int $south): array
    {
        return [
            'coordinate' => '('.($position['row'] + 1).', '.($position['column'] + 1).')',
            'row' => $position['row'] + 1,
            'column' => $position['column'] + 1,
            'north' => $north,
            'east' => $east,
            'south' => $south,
        ];
    }

    /**
     * Find the starting position of the player in the grid, marked by 'X'.
     * @return array{row: int, column: int}
     */
    private function startPosition(): array
    {
        foreach (self::GRID as $row => $line) {
            $column = strpos($line, 'X');

            if ($column !== false) {
                return [
                    'row' => $row,
                    'column' => $column,
                ];
            }
        }

        throw new \LogicException('The hidden item game grid must contain a starting position.');
    }

    /**
     * Check if the cell at the given row and column is traversable (either '.' or 'X').
     * @return bool
     */
    private function isTraversable(int $row, int $column): bool
    {
        $cell = self::GRID[$row][$column] ?? '#';

        return $cell === '.' || $cell === 'X';
    }

    /**
     * Check if the cell at the given row and column is a clear path (marked with '.').
     * @return bool
     */
    private function isClearPath(int $row, int $column): bool
    {
        return (self::GRID[$row][$column] ?? '#') === '.';
    }
}
