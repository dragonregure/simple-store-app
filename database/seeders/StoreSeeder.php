<?php

namespace Database\Seeders;

use App\Models\Store;
use App\Models\User;
use Illuminate\Database\Seeder;

class StoreSeeder extends Seeder
{
    /**
     * Seed basic stores for local testing.
     */
    public function run(): void
    {
        $user = User::query()->where('email', 'test@example.com')->first();

        if ($user === null) {
            return;
        }

        foreach (['Main Store', 'Outlet Store', 'Warehouse Store', 'Weekend Store', 'Online Store'] as $storeName) {
            Store::query()->updateOrCreate(
                [
                    'user_id' => $user->id,
                    'store_name' => $storeName,
                ],
            );
        }
    }
}
