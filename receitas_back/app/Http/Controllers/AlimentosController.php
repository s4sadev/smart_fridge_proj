<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Alimentos;

class AlimentosController extends Controller
{
    public function index()
    {
        $alimentos = Alimentos::all();
        return response()->json($alimentos);
    }

    public function store(Request $request)
    {
        $alimentos = Alimentos::create($request->all());
        return response()->json($alimentos, 201);
    }

    public function show($id)
    {
        $alimentos = Alimentos::findOrFail($id);
        return response()->json($alimentos);
    }

    public function update(Request $request, $id)
    {
        $alimentos = Alimentos::findOrFail($id);
        $alimentos->update($request->all());
        return response()->json($alimentos);
    }

    public function destroy($id)
    {
        $alimentos = Alimentos::findOrFail($id);
        $alimentos->delete();
        return response()->json(['message' => 'Alimento deletado'], 200);
    }
}