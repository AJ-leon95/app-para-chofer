<?php

namespace App\Http\Controllers;

use App\Models\casaModel;
use Illuminate\Http\Request;

class casaController extends Controller
{
    public function index()
    {
        return  casaModel::all();
    }

    public function show($id)
    {
        return casaModel::find($id);
    }
        public function store(Request $request)
    {   
        $rutaFoto = null;
        if ($request->hasFile('foto')) {
            $rutaFoto = $request->file('foto')->store('casas', 'public');
        }
        $casa = new casaModel();
        $casa->lugar_referencia = $request->lugar_referencia;
        $casa->latitud = $request->latitud;
        $casa->longitud = $request->longitud;
        $casa->direccion = $request->direccion;
        $casa->foto_url = $rutaFoto;
        $casa->propietario = $request->propietario;
        $casa->save();
        return response()->json($casa, 201);
    }
    public function update(Request $request, $id)
    {
        $casa = casaModel::find($id);
        if (!$casa) {
            return response()->json(['message' => 'Casa no encontrada'], 404);
        }
        $casa->lugar_referencia = $request->lugar_referencia;
        $casa->latitud = $request->latitud;
        $casa->longitud = $request->longitud;
        $casa->direccion = $request->direccion;
        $casa->foto_url = $request->foto_url;
        $casa->propietario = $request->propietario;
        $casa->save();
        return response()->json($casa);
    }
    public function destroy($id)
    {
        $casa = casaModel::find($id);
        if (!$casa) {
            return response()->json(['message' => 'Casa no encontrada'], 404);
        }
        $casa->delete();
        return response()->json(['message' => 'Casa eliminada']);
    }
}
