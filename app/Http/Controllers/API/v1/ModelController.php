<?php

namespace App\Http\Controllers\API\v1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreModelRequest;
use App\Http\Requests\UpdateModelRequest;
use App\Models\CarModel;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class ModelController extends Controller
{
        /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $models = CarModel::all();

            $json = response()->json($models);

            Log::debug("The route /Model has been accessed : ModelController@index()");
            Log::debug($json);

            return $json;
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreModelRequest $request)
    {
            $this->validate($request, [
                'licensePlate' => 'required|max:100',
                'isUsable' => 'required|bool',
            ]);

        $model = CarModel::create([
                'licensePlate' => $request->licensePlate,
                'isUsable' => $request->isUsable,
            ]);

            $json = response()->json($model, 201);

            Log::debug("The route /Model has been accessed : ModelController@store()");
            Log::debug($json);

            return $json;
    }

    public function show(CarModel $model)
    {
            $json = response()->json($model);

            Log::debug("The route /Model has been accessed : ModelController@show()");
            Log::debug($json);

            return $json;
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateModelRequest $request, CarModel $model)
    {
            $this->validate($request, [
                'licensePlate' => 'required|max:100',
                'isUsable' => 'required|bool',
            ]);
        $model->update([
                'licensePlate' => $request->licensePlate,
                'isUsable' => $request->isUsable,
            ]);

            $json = response()->json($model);

            Log::debug("The route /Model has been accessed : ModelController@update()");
            Log::debug($json);

            return $json;
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(CarModel $model)
    {
        $model->delete();

            $json = response()->json(1);

            Log::debug("The route /Model has been accessed : ModelController@destroy()");
            Log::debug($json);

            return $json;

    }

    public function countModel()
    {
        Log::debug("The route /countModel has been accessed : ModelController@countModel()");
        return DB::select('call ps_count_model_booking();');
    }
}
