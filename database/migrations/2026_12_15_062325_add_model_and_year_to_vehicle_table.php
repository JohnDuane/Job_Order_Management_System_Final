<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('Vehicle', function (Blueprint $table): void {
            $table->string('model')->nullable()->after('make');
            $table->unsignedSmallInteger('year')->nullable()->after('model');
        });

        DB::transaction(function (): void {
            foreach (DB::table('Vehicle')->lazyById(200, 'vehicle_id') as $vehicle) {
                $pattern = '/^(Rolls Royce|Land Rover|Alfa Romeo|Aston Martin|Great Wall|Mercedes Benz|\S+)\s+(.+?)\s+((?:19|20)\d{2})$/iu';
                if (! preg_match($pattern, trim($vehicle->make), $parts)) {
                    continue;
                }

                DB::table('Vehicle')->where('vehicle_id', $vehicle->vehicle_id)->update([
                    'make' => $parts[1],
                    'model' => $parts[2],
                    'year' => (int) $parts[3],
                ]);
            }
        });
    }

    public function down(): void
    {
        DB::transaction(function (): void {
            foreach (DB::table('Vehicle')->lazyById(200, 'vehicle_id') as $vehicle) {
                $description = trim(implode(' ', [$vehicle->make, $vehicle->model, $vehicle->year]));
                if (mb_strlen($description) > 255) {
                    throw new RuntimeException('The combined vehicle description exceeds the original make column length.');
                }

                DB::table('Vehicle')->where('vehicle_id', $vehicle->vehicle_id)->update(['make' => $description]);
            }
        });

        Schema::table('Vehicle', function (Blueprint $table): void {
            $table->dropColumn(['model', 'year']);
        });
    }
};
