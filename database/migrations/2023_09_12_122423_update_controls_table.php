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
                        DROP PROCEDURE IF EXISTS ps_control_booking;

                        CREATE PROCEDURE ps_control_booking(IN i_booking_id INT)
                        BEGIN
                        select controls.* from controls
                        inner join bookings on controls.booking_id = bookings.id
                        where controls.booking_id = i_booking_id;
                        END;'
        );
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::unprepared('  DROP PROCEDURE IF EXISTS ps_control_booking;');
    }
};
