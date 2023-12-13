<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::unprepared('
                        DROP PROCEDURE IF EXISTS ps_count_model_booking;

                        CREATE PROCEDURE ps_count_model_booking()
                        BEGIN
                            SELECT COUNT(*),carModels.name FROM carModels
                            INNER JOIN cars on cars.carModel_id = carModels.id
                            INNER JOIN bookings on bookings.car_id = cars.id
                            GROUP BY carModels.name;
                        END;'
        );
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::unprepared('  DROP PROCEDURE IF EXISTS ps_count_model_booking;');
    }
};
