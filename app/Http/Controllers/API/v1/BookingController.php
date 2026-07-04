<?php

namespace App\Http\Controllers\API\v1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreBookingRequest;
use App\Http\Requests\UpdateBookingRequest;
use App\Models\Booking;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class BookingController extends Controller
{
        /**
     * Display a listing of the resource.
     */
    public function index()
    {
            $bookings = Booking::all();

            $json = response()->json($bookings);

            Log::debug("The route /Booking has been accessed : BookingController@index()");
            Log::debug($json);

            return $json;
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreBookingRequest $request)
    {
        //dd($request->validate());
            $this->validate($request, [
                'beginDate' => 'required|date',
                'endingDate' => 'required|date',
                'user_id' => 'required|integer',
                'car_id' => 'required|integer',
                'status_id' => 'required|integer',
                'path_id' => 'required|integer',
                'beginAgency_id' => 'required|integer',
                'endAgency_id' => 'required|integer',
            ]);

        $booking = Booking::create([
            'beginDate' => $request->beginDate,
            'endingDate' => $request->endingDate,
            'user_id' => $request->user_id,
            'car_id' => $request->car_id,
            'status_id' => $request->status_id,
            'path_id' => $request->path_id,
            'beginAgency_id' => $request->beginAgency_id,
            'endAgency_id' => $request->endAgency_id,
            ]);

            $json = response()->json($booking, 201);

            Log::debug("The route /Booking has been accessed : BookingController@store()");
            Log::debug($json);

            return $json;
    }

    public function show(Booking $booking)
    {
            $json = response()->json($booking);

            Log::debug("The route /Booking has been accessed : BookingController@show()");
            Log::debug($json);

            return $json;
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateBookingRequest $request, Booking $booking)
    {
            $this->validate($request, [
                'name' => 'required|max:100',
            ]);
        $booking->update([
                "name" => $request->name,
            ]);

            $json = response()->json($booking);

            Log::debug("The route /Booking has been accessed : BookingController@update()");
            Log::debug($json);

            return $json;
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Booking $booking)
    {
        $booking->delete();

            $json = response()->json(1);

            Log::debug("The route /Booking has been accessed : BookingController@destroy()");
            Log::debug($json);

            return $json;

    }

    /**
     * Display a listing of the resource.
     */
    public function indexDesk()
    {
        Log::debug("The route /Booking has been accessed : BookingController@indexDesk()");
        return DB::select('call ps_bookings_car_model_agency_user_status();');
    }

    public function showDesk(Booking $booking)
    {
        Log::debug("The route /Booking has been accessed : BookingController@showDesk()");
        return DB::select('call ps_control_booking(?);',[$booking['id']]);
    }
    public function showWeb(Booking $booking)
    {
        Log::debug("The route /Booking has been accessed : BookingController@showDesk()");
        return DB::select('call ps_bookings_car_model_agency_user_status_get_one(?);',[$booking['id']]);

    }
    public function indexMobile()
    {
        Log::debug("The route /Booking has been accessed : BookingController@indexMobile()");
        return DB::select('call ps_bookings_car_model_user_status();');
    }
}
