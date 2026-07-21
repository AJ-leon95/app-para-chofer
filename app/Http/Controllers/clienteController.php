<?php

namespace App\Http\Controllers;

use App\Models\clienteModel;
use Illuminate\Http\Request;

class clienteController extends Controller
{
    public function index()
    {
        return clienteModel::all();
    }
    public function buscarNombre(Request $request)
    {
        $texto = $request->input('nombre');
        $clientes = clienteModel::where('nombres', 'like', '%' . $texto . '%')
            ->orWhere('apellidos', 'like', '%' . $texto . '%')
            ->get();
        return response()->json($clientes);
    }
    public function show($id_cli)
    {
        return clienteModel::with('casa')->find($id_cli);
    }
    public function store(Request $request)
    {
        $cliente = clienteModel::create($request->all());
        return response()->json($cliente, 201);
    }
    public function update(Request $request, $id_cli)
    {
        $cliente = clienteModel::find($id_cli);
        if (!$cliente) {
            return response()->json(['message' => 'Cliente no encontrado'], 404);
        }
        $cliente->nombres = $request->nombres;
        $cliente->apellidos = $request->apellidos;
        $cliente->telefono_cli = $request->telefono_cli;
        $cliente->save();
        return response()->json($cliente);
    }
    public function destroy($id_cli)
    {
        $cliente = clienteModel::find($id_cli);
        if (!$cliente) {
            return response()->json(['message' => 'Cliente no encontrado'], 404);
        }
        $cliente->delete();
        return response()->json(['message' => 'Cliente eliminado']);
    }
}
