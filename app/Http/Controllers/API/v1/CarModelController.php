<?php

namespace App\Http\Controllers\API\v1;

use App\Http\Controllers\Controller;
use App\Models\CarModel;
use Illuminate\Support\Facades\Log;


class CarModelController extends Controller
{
    public function index()
    {
        $carModels = CarModel::all();

        $json = response()->json($carModels);

        Log::debug("The route /Model has been accessed : CarModelController@index()");
        Log::debug($json);

        return $json;
    }
}
