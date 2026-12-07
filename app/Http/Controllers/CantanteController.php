<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cantante;
use Illuminate\Validation\Rule;

class CantanteController extends Controller
{
    public function readAll()
    {
        $cantantes = Cantante::with('canciones')->orderBy('nombre_artistico', 'asc')
            ->get();

        if ($cantantes === null || $cantantes->isEmpty()) {
            return response()->json([
                'mensaje' => 'No se encontraron cantantes'
            ], 200);
        }

        return response()->json([
            'mensaje' => 'Lista de cantantes obtenida correctamente',
            'cantantes' => $cantantes
        ], 200);
    }

    public function readOne($id)
    {
        $profesoree = Cantante::with('canciones')->find($id);

        if (!$profesoree) {
            return response()->json([
                'mensaje' => 'Cantante no encontrado'
            ], 404);
        }

        return response()->json([
            'mensaje' => 'Cantante encontrado correctamente',
            'cantante' => $profesoree
        ], 200);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nombre_artistico' => 'required|string|max:255|unique:cantantes,nombre_artistico',
            'fecha_nacimiento' => 'required|date',
        ]);

        $profesoree = Cantante::create($data);

        return response()->json([
            'mensaje' => 'Cantante registrado correctamente',
            'cantante' => $profesoree
        ], 200);
    }

    public function update(Request $request, $id)
    {
        $profesoree = Cantante::find($id);

        if (!$profesoree) {
            return response()->json([
                'mensaje' => 'Cantante no encontrado'
            ], 404);
        }

        $data = $request->validate([
            'nombre_artistico' => ['required', 'string', 'max:255',
            Rule::unique('cantantes')->ignore($profesoree->id)],
            'fecha_nacimiento' => 'required|date',
        ]);

        $profesoree->update($data);

        return response()->json([
            'mensaje' => 'Cantante actualizado correctamente',
            'cantante' => $profesoree
        ], 200);
    }

    public function toggleActive($id)
    {
        $profesoree = Cantante::find($id);

        if (!$profesoree) {
            return response()->json([
                'mensaje' => 'Cantante no encontrado'
            ], 404);
        }

        $profesoree->update([
            'activo' => !$profesoree->activo
        ]);

        return response()->json([
            'mensaje' => $profesoree->activo
                ? 'Cantante activado correctamente'
                : 'Cantante desactivado correctamente',
            'cantante' => $profesoree
        ], 200);
    }

    public function delete($id)
    {
        $profesoree = Cantante::find($id);

        if (!$profesoree) {
            return response()->json([
                'mensaje' => 'Cantante no encontrado'
            ], 404);
        }

        $profesoree->delete();

        return response()->json([
            'mensaje' => 'Cantante eliminado correctamente'
        ], 200);
    }
}
