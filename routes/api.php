<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;
use App\Models\User;


/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

    Route::apiResource('posts', PostController::class);

Route::post('/register', function (Request $req) {
    $user = User::create([
        'name' => $req->name,
        'email' => $req->email,
        'password' => Hash::make($req->password),
    ]);

    return response()->json($user);
});

Route::post('/login', function (Request $req) {
    $user = User::where('email', $req->email)->first();

    if (! $user || ! Hash::check($req->password, $user->password)) {
        return response()->json(['message' => 'Invalid credentials'], 401);
    }

    // Token create
    $token = $user->createToken('api-token')->plainTextToken;

    return response()->json([
        'token' => $token
    ]);
});
