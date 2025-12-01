<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Models\Sensor;
class SensorController extends Controller
{
   public function index()
    {
        //return response()->json(Sensor::orderBy('id', 'desc')->take(20)->get());
        //return Sensor::all();
        //$datos = DB::table('sensors')->pluck('sensor1')->map(fn($v)=>floatval($v));
        //$datos = Sensor::all();
        //dd($datos);
        //return view('welcome',compact('datos'));
        $datos = sensor::orderBy('created_at','desc')->take(20)->pluck('sensor1');
        return view('welcome',compact('datos'));
    }

    public function vistaSensores()
    {
    $datos = Sensor::orderby('created_at','desc')
                            ->take(20)
                            ->pluck('sensor1')
                            ->map(fn($v)=>floatval($v))
                            ->values();
    
    return response()->json($datos);
}
    public function store(Request $request)
{

    $request->validate([
        'valor' => 'required|numeric',
    ]);


    $sensor = new Sensor();
    $sensor->sensor1 = $request->valor;

    $sensor->save();


    $maxRegistros = 20;

    $total = Sensor::count();
    if ($total > $maxRegistros) {
        $excedente = $total - $maxRegistros;
        Sensor::orderBy('created_at', 'asc')->limit($excedente)->delete();
    }

    return response()->json(['mensaje' => 'Datos guardados y limpieza realizada']);
}
}
