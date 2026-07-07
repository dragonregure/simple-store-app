<?php

namespace App\Console\Commands;

use App\Support\HiddenItemGame;
use Illuminate\Console\Command;
use Symfony\Component\Console\Command\Command as CommandStatus;

class FindHiddenItem extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'game:hidden-item
        {--north= : Optional north/up step count A}
        {--east= : Optional east/right step count B}
        {--south= : Optional south/down step count C}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'List probable hidden item coordinates for the grid path order: north, east, then south.';

    public function handle(HiddenItemGame $game): int
    {
        // Validate the provided step options and retrieve them as an array.
        $steps = $this->steps();

        if ($steps === false) {
            return CommandStatus::FAILURE;
        }

        $this->info('Hidden Item Game');
        $this->line('Grid:');

        // Display the grid to the console.
        foreach ($game->grid() as $row) {
            $this->line($row);
        }

        // Find the probable item locations based on the provided steps.
        $locations = $game->probableItemLocations(
            north: $steps['north'],
            east: $steps['east'],
            south: $steps['south'],
        );

        $this->newLine();

        if ($locations === []) {
            $this->warn('No probable item coordinates were found for the requested path.');

            return CommandStatus::SUCCESS;
        }

        $this->table(
            ['Coordinate', 'A North', 'B East', 'C South'],
            array_map(
                fn (array $location): array => [
                    $location['coordinate'],
                    (string) $location['north'],
                    (string) $location['east'],
                    (string) $location['south'],
                ],
                $locations,
            ),
        );

        return CommandStatus::SUCCESS;
    }

    /**
     * Fetch the step options provided by the user and validate them.
     * Needs all three options to be provided together or none at all.
     * @return array{north: int|null, east: int|null, south: int|null}|false
     */
    private function steps(): array|false
    {
        $north = $this->stepOption('north');
        $east = $this->stepOption('east');
        $south = $this->stepOption('south');

        if ($north === false || $east === false || $south === false) {
            return false;
        }

        $providedSteps = array_filter(
            [$north, $east, $south],
            fn (?int $step): bool => $step !== null,
        );

        if ($providedSteps !== [] && count($providedSteps) !== 3) {
            $this->error('Provide all three options together: --north, --east, and --south.');

            return false;
        }

        return [
            'north' => $north,
            'east' => $east,
            'south' => $south,
        ];
    }

    private function stepOption(string $name): int|false|null
    {
        $value = $this->option($name);

        if ($value === null) {
            return null;
        }

        if (! is_numeric($value) || (int) $value < 1 || (string) (int) $value !== (string) $value) {
            $this->error('The --'.$name.' option must be a positive whole number.');

            return false;
        }

        return (int) $value;
    }
}
