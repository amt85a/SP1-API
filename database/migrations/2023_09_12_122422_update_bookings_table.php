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
                        DROP PROCEDURE IF EXISTS ps_bookings_car_model_agency_user_status;

                        CREATE PROCEDURE ps_bookings_car_model_agency_user_status()
                        BEGIN
                            select bookings.id,models.name as model,cars.licensePlate,agencies.name as agency,users.firstName,users.lastName,users.businessName,status.name as status from bookings
                            inner join cars on bookings.car_id = cars.id
                            inner join models on cars.model_id = models.id
                            inner join agencies on bookings.agency_id = agencies.id
                            inner join users on bookings.user_id = users.id
                            inner join status on bookings.status_id = status.id;
                        END;'
        );
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::unprepared('  DROP PROCEDURE IF EXISTS ps_bookings_car_model_agency_user_status;');
    }
};
