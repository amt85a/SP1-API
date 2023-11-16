<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller as Controller;
use Illuminate\Support\Facades\Log;


class BaseController extends Controller
{
    /**
     * success response method.
     *
     * @return \Illuminate\Http\Response
     */
    public function sendResponse($result, $message)
    {
        $response = [
            'success' => [
                'token'=>$result['token']
            ],
        ];

        $json = response()->json($response, 200);
        Log::debug($json);
        return $json;
    }


    /**
     * return error response.
     *
     * @return \Illuminate\Http\Response
     */
    public function sendError($error, $errorMessages = [], $code = 404)
    {
        $response = [
            'success' => $error,
        ];


        if(!empty($errorMessages)){
            $response = $errorMessages;
        }

        $json = response()->json($response, $code);
        Log::debug($json);
        return $json;
    }
}
