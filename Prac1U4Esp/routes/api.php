<?php

use App\Http\Controllers\SensorController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Models\Sensor;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});
Route::get('/sensores', function () {
    $datos = sensor::orderBy('created_at','desc')->take(20)->get();
    //$datos = DB::table('sensors')->pluck('sensor1')->map(fn($v)=>floatval($v));
    //dd($datos);
    //return view('welcome',compact('datos'));
    return response()->json($datos);
});
Route::get('/sensores', function () {
    $data = Sensor::orderBy('created_at', 'desc')->take(20)->get();
    return response()->json($data);
});
Route::get('/sensores',[SensorController::class,'index']);
Route::get('/sensores',[SensorController::class,'vistaSensores']);
Route::post('/sensores',[SensorController::class,'store']);