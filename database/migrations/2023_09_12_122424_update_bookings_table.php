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
                        DROP PROCEDURE IF EXISTS ps_bookings_car_model_agency_user_status_get_one;

                        CREATE PROCEDURE ps_bookings_car_model_agency_user_status_get_one(IN i_booking_id INT)
                        BEGIN
                            select bookings.id,bookings.beginDate,bookings.endingDate,carModels.name as model,cars.licensePlate,agencies.name as agencyName,agencies.postalCode as agencyPostalCode,agencies.location as agencyLocation,users.firstName,users.lastName,users.businessName,status.name as status,users.phoneNumber as driverPhoneNumber,paths.type as pathType from bookings
                            inner join cars on bookings.car_id = cars.id
                            inner join carModels on cars.carModel_id = carModels.id
                            inner join agencies on ((bookings.beginAgency_id = agencies.id) AND (bookings.endAgency_id = agencies.id))
                            inner join users on bookings.user_id = users.id
                            inner join status on bookings.status_id = status.id
                            inner join paths on bookings.path_id = paths.id
                            where bookings.id = i_booking_id;
                        END;
'
        );
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::unprepared('  DROP PROCEDURE IF EXISTS ps_bookings_car_model_agency_user_status_get_one;');
    }
};

