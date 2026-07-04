<?php

namespace App\Http\Controllers\API\v1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Models\User;
use Illuminate\Support\Facades\Log;

class UserController extends Controller
{
        /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $users = User::all();

            $json = response()->json($users);

            Log::debug("The route /User has been accessed : UserController@index()");
            Log::debug($json);

            return $json;
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreUserRequest $request)
    {
            $this->validate($request, [
                'password' => 'required|max:100',
            ]);

        $user = User::create([
                'password' => $request->password,
            ]);

            $json = response()->json($user, 201);

            Log::debug("The route /User has been accessed : UserController@store()");
            Log::debug($json);

            return $json;
    }

    public function show(User $user)
    {
            $json = response()->json($user);

            Log::debug("The route /User has been accessed : UserController@show()");
            Log::debug($json);

            return $json;
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateUserRequest $request, User $user)
    {
            $this->validate($request, [
                'password' => 'required|max:100',
            ]);
        $user->update([
                "password" => $request->password,
            ]);

            $json = response()->json($user);

            Log::debug("The route /User has been accessed : UserController@update()");
            Log::debug($json);

            return $json;
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
    {
        $user->delete();

            $json = response()->json(1);

            Log::debug("The route /User has been accessed : UserController@destroy()");
            Log::debug($json);

            return $json;

    }

    public function getDrivers() {
        $drivers = User::where('typeUsers_id', 3)->get();
        $json = response()->json($drivers);
        Log::debug("The route /User has been accessed : UserController@getDrivers()");
        Log::debug($json);

        return $json;
    }

    public function getUserByEmail($email) {
        return DB::select('call ps_get_user_by_email(?);',$email);
    }
}
