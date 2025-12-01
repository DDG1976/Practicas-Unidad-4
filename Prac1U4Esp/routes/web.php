<?php

use Illuminate\Support\Facades\Route;
use App\Models\Sensor;

Route::get('/', function () {
    $datos = sensor::orderBy('created_at','desc')->take(20)->pluck('sensor1');
    //$datos = DB::table('sensors')->pluck('sensor1')->map(fn($v)=>floatval($v));
    //dd($datos);
    return view('welcome',compact('datos'));
});

