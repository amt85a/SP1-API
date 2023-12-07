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
                        DROP PROCEDURE IF EXISTS ps_car_booking_control;

                        CREATE PROCEDURE ps_car_booking_control()
                        BEGIN
                        select cars.*,controls.mileage from cars
                        inner join bookings on bookings.car_id = cars.id
                        inner join controls on controls.booking_id = bookings.id
                        GROUP by cars.id;
                        END;'
        );
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::unprepared('  DROP PROCEDURE IF EXISTS ps_car_booking_control;');
    }
};
