<?php

namespace App\Http\Controllers\API\v1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCarRequest;
use App\Http\Requests\UpdateCarRequest;
use App\Models\Car;
use Illuminate\Support\Facades\Log;

class CarController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $car = Car::all();

        $json = response()->json($car);

        Log::debug("The route /Booking has been accessed : BookingController@index()");
        Log::debug($json);

        return $json;
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreCarRequest $request)
    {
        $this->validate($request, [
            'name' => 'required|max:100',
        ]);

        $car = Car::create([
            'name' => $request->name,
        ]);

        $json = response()->json($car, 201);

        Log::debug("The route /car has been accessed : CarController@store()");
        Log::debug($json);

        return $json;
    }

    public function show(Car $car)
    {
        $json = response()->json($car);

        Log::debug("The route /car has been accessed : CarController@show()");
        Log::debug($json);

        return $json;
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateCarRequest $request, Car $car)
    {
        $this->validate($request, [
            'name' => 'required|max:100',
        ]);
        $car->update([
            "name" => $request->name,
        ]);

        $json = response()->json($car);

        Log::debug("The route /car has been accessed : CarController@update()");
        Log::debug($json);

        return $json;
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Car $car)
    {
        $car->delete();

        $json = response()->json(1);

        Log::debug("The route /car has been accessed : CarController@destroy()");
        Log::debug($json);

        return $json;

    }
}
