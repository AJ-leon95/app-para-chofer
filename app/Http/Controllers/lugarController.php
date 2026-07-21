<?php

namespace App\Http\Controllers;

use App\Models\lugarModel;
use Illuminate\Http\Request;

class lugarController extends Controller
{
    public function index()
    {
        return lugarModel::all();
    }
    public function store(Request $request)
    {
        $lugar = new lugarModel();
        $lugar->nombre = $request->nombre;
        $lugar->lugar_referencia = $request->lugar_referencia;
        $lugar->latitud_lugar = $request->latitud_lugar;
        $lugar->longitud_lugar = $request->longitud_lugar;
        $lugar->save();
        return response()->json($lugar, 201);
    }
    public function show($id_lugar)
    {
        return lugarModel::find($id_lugar);
    }
    public function update(Request $request, $id_lugar)
    {
        $lugar = lugarModel::find($id_lugar);
        if (!$lugar) {
            return response()->json(['message' => 'Lugar no encontrado'], 404);
        }
        $lugar->nombre = $request->nombre;
        $lugar->lugar_referencia = $request->lugar_referencia;
        $lugar->latitud_lugar = $request->latitud_lugar;
        $lugar->longitud_lugar = $request->longitud_lugar;
        $lugar->save();
        return response()->json($lugar);
    }
    public function destroy($id_lugar)
    {
        $lugar = lugarModel::find($id_lugar);
        if (!$lugar) {
            return response()->json(['message' => 'Lugar no encontrado'], 404);
        }
        $lugar->delete();
        return response()->json(['message' => 'Lugar eliminado']);
    }


    public function calcularPrecio(Request $request, $id_lug)
    {
        // 1. Buscamos el lugar destino en la base de datos usando el id que viene en la URL
        $lugar = lugarModel::find($id_lug);

        // 2. Si no existe ese lugar, devolvemos un error 404 en vez de seguir
        if (!$lugar) {
            return response()->json(['message' => 'Lugar no encontrado'], 404);
        }

        // 3. Tomamos la latitud y longitud ACTUAL del chofer, que vienen en el body/query del request
        $lat_chofer = $request->latitud;
        $long_chofer = $request->longitud;

        // 4. Calculamos la distancia en km usando Haversine, entre el chofer y el lugar destino
        $distancia_km = $this->haversine($lat_chofer, $long_chofer, $lugar->latitud_lugar, $lugar->longitud_lugar);

        // 5. Aplicamos la fórmula del precio: base + (distancia * precio por km)
        $precio = 1.50 + ($distancia_km * 0.50);

        // 6. Devolvemos todo junto en un JSON: distancia, precio y la descripción de cómo llegar
        return response()->json([
            'distancia_km' => round($distancia_km, 2),   // redondeado a 2 decimales
            'precio' => round($precio, 2),
            'lugar_referencia' => $lugar->lugar_referencia
        ]);
    }

    private function haversine($lat1, $lon1, $lat2, $lon2)
    {
        // Radio promedio de la Tierra en kilómetros (constante de la fórmula)
        $radioTierra = 6371;

        // Convertimos la DIFERENCIA de latitudes y longitudes de grados a radianes
        // (las funciones trigonométricas de PHP trabajan en radianes, no en grados)
        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);

        // Fórmula de Haversine propiamente dicha (así se llama esta parte matemática)
        $a = sin($dLat / 2) * sin($dLat / 2) +
            cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
            sin($dLon / 2) * sin($dLon / 2);

        // Convertimos el resultado intermedio "a" en un ángulo central "c"
        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        // Multiplicamos el ángulo por el radio de la Tierra para obtener la distancia real en km
        return $radioTierra * $c;
    }
}
