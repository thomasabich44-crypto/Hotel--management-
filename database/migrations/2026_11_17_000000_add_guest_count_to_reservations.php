<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::connection()->getDriverName() === 'mysql'
            && DB::table('room_types')->where('capacity', 0)->exists()) {
            throw new \RuntimeException('Cannot enforce positive room capacity while zero-capacity room types exist.');
        }

        Schema::table('reservations', function (Blueprint $table): void {
            $table->unsignedInteger('guest_count')->default(1)->after('guest_id');
        });

        if (DB::connection()->getDriverName() === 'mysql') {
            $this->addCheck('reservations', 'reservations_guest_count_positive', 'guest_count > 0');
            $this->addCheck('room_types', 'room_types_positive_capacity', 'capacity > 0');
        }
    }

    public function down(): void
    {
        if (DB::connection()->getDriverName() === 'mysql') {
            $this->dropCheck('room_types', 'room_types_positive_capacity');
            $this->dropCheck('reservations', 'reservations_guest_count_positive');
        }

        Schema::table('reservations', function (Blueprint $table): void {
            $table->dropColumn('guest_count');
        });
    }

    private function addCheck(string $table, string $name, string $expression): void
    {
        if (! $this->checkExists($table, $name)) {
            DB::statement("ALTER TABLE {$table} ADD CONSTRAINT {$name} CHECK ({$expression})");
        }
    }

    private function dropCheck(string $table, string $name): void
    {
        if ($this->checkExists($table, $name)) {
            DB::statement("ALTER TABLE {$table} DROP CHECK {$name}");
        }
    }

    private function checkExists(string $table, string $name): bool
    {
        return DB::table('information_schema.table_constraints')
            ->where('constraint_schema', DB::connection()->getDatabaseName())
            ->where('table_name', $table)
            ->where('constraint_name', $name)
            ->where('constraint_type', 'CHECK')
            ->exists();
    }
};
