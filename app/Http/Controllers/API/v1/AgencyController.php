<?php

namespace App\Http\Controllers\API\v1;

use App\Http\Controllers\Controller;
use App\Models\Agency;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class AgencyController extends Controller
{
    public function index()
    {
        $agencies = Agency::all();

        $json = response()->json($agencies);

        Log::debug("The route /Model has been accessed : AgencyController@index()");
        Log::debug($json);

        return $json;
    }

}
