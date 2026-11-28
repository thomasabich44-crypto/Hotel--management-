<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    private const ROOM_TYPES = [
        ['name' => 'Single Room', 'aliases' => ['Single'], 'description' => 'Comfortable room for one guest.', 'capacity' => 1, 'base_rate' => 4500.00],
        ['name' => 'Double Room', 'aliases' => ['Double'], 'description' => 'Room with one double bed.', 'capacity' => 2, 'base_rate' => 6500.00],
        ['name' => 'Twin Room', 'aliases' => [], 'description' => 'Room with two separate beds.', 'capacity' => 2, 'base_rate' => 6500.00],
        ['name' => 'Triple Room', 'aliases' => [], 'description' => 'Room accommodating up to three guests.', 'capacity' => 3, 'base_rate' => 8000.00],
        ['name' => 'Deluxe Room', 'aliases' => [], 'description' => 'Upgraded room with premium amenities.', 'capacity' => 2, 'base_rate' => 9000.00],
        ['name' => 'Executive Room', 'aliases' => [], 'description' => 'Executive room with additional workspace and amenities.', 'capacity' => 2, 'base_rate' => 11000.00],
        ['name' => 'Suite Room', 'aliases' => ['Suite'], 'description' => 'Premium suite with a separate living area.', 'capacity' => 4, 'base_rate' => 11000.00],
        ['name' => 'Family Room', 'aliases' => [], 'description' => 'Spacious room for families.', 'capacity' => 4, 'base_rate' => 10000.00],
        ['name' => 'Presidential Suite', 'aliases' => [], 'description' => 'Premium suite with expanded space and amenities.', 'capacity' => 4, 'base_rate' => 20000.00],
    ];

    public function up(): void
    {
        DB::transaction(function (): void {
            foreach (self::ROOM_TYPES as $roomType) {
                $existing = DB::table('room_types')
                    ->whereRaw('LOWER(name) = ?', [strtolower($roomType['name'])])
                    ->first();

                if (! $existing) {
                    foreach ($roomType['aliases'] as $alias) {
                        $existing = DB::table('room_types')
                            ->whereRaw('LOWER(name) = ?', [strtolower($alias)])
                            ->first();

                        if ($existing) {
                            break;
                        }
                    }
                }

                if ($existing) {
                    if ($existing->name !== $roomType['name']) {
                        DB::table('room_types')
                            ->where('id', $existing->id)
                            ->update(['name' => $roomType['name'], 'updated_at' => now()]);
                    }

                    continue;
                }

                DB::table('room_types')->insert([
                    'name' => $roomType['name'],
                    'description' => $roomType['description'],
                    'capacity' => $roomType['capacity'],
                    'base_rate' => $roomType['base_rate'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        });
    }

    public function down(): void
    {
        // Keep room types on rollback so user-created room assignments are never deleted.
    }
};
