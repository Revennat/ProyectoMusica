<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cancion;
use App\Models\Cantante;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;

class CancionController extends Controller
{

    public function readAll()
    {
        $canciones = Cancion::with('cantante')->orderBy('nombre', 'asc')
            ->get();

        if ($canciones === null || $canciones->isEmpty()) {
            return response()->json([
                'mensaje' => 'No se encontraron canciones'
            ], 200);
        }

        return response()->json([
            'mensaje' => 'Lista de canciones obtenida correctamente',
            'canciones' => $canciones
        ], 200);
    }

    public function readAllbyCantante(Cantante $cantante)
    {
        if ($cantante === null) {
            return response()->json([
                'mensaje' => 'Cantante no encontrado'
            ], 404);
        }

        $canciones = $cantante->canciones()->with('cantante')->orderBy('nombre', 'asc')
            ->get();

        if ($canciones === null || $canciones->isEmpty()) {
            return response()->json([
                'mensaje' => 'No se encontraron canciones para este cantante'
            ], 200);
        }

        return response()->json([
            'mensaje' => 'Lista de canciones obtenida correctamente',
            'canciones' => $canciones
        ], 200);
    }

    public function readAllByDuracionGlobal(string $orden)
    {
        $canciones = Cancion::with('cantante')
            ->orderBy('duracion', $orden)
            ->get();

        return response()->json([
        'mensaje' => 'Canciones ordenadas por duración',
        'canciones' => $canciones,
        ], 200);
    }

    public function readOne(Cantante $cantante, int $idcancion)
    {
        $profesoree = $cantante->canciones()->with('cantante')->find($idcancion);

        if (!$profesoree) {
            return response()->json([
                'mensaje' => 'Cancion no encontrada'
            ], 404);
        }

        return response()->json([
            'mensaje' => 'Cancion encontrada correctamente',
            'cancion' => $profesoree
        ], 200);
    }

    public function store(Request $request, Cantante $cantante)
    {
        $data = $request->validate([
            'nombre' => 'required|string|max:255|unique:canciones,nombre',
            'duracion' => 'required|integer|min:1',
        ]);


        $profesoree = $cantante->canciones()->create($data);

        if (!$profesoree) {
            return response()->json([
                'mensaje' => 'Error al registrar la canción'
            ], 500);
        }

        return response()->json([
            'mensaje' => 'Cancion registrada correctamente',
            'cancion' => $profesoree
        ], 200);
    }

    public function update(Request $request, Cantante $cantante, int $idCancion)
    {
        $cancion = $cantante->canciones()->find($idCancion);

        if (!$cancion) {
            return response()->json([
                'mensaje' => 'Canción no encontrada para este cantante',
            ], 404);
        }

        $data = $request->validate([
            'nombre' => [
                'required',
                'string',
                'max:255',
                Rule::unique('canciones', 'nombre')
                    ->ignore($cancion),
                ],
                'duracion' => ['required', 'integer', 'min:1'],]
            , ['nombre.unique' => 'Este cantante ya tiene otra canción con ese nombre.',]);

        $cancion->update($data);

        return response()->json([
        'mensaje' => 'Canción actualizada correctamente',
        'cancion' => $cancion,
        ], 200);
    }

    public function toggleActive(Cantante $cantante, int $idCancion)
    {
    return DB::transaction(function () use ($cantante, $idCancion) {
        $cancion = $cantante->canciones()->lockForUpdate()->find($idCancion);

        if (!$cancion) {
            return response()->json([
                'mensaje' => 'Canción no encontrada para este cantante',
            ], 404);
        }

        $cancion->activo = !$cancion->activo;
        $cancion->save();

        return response()->json([
            'mensaje' => $cancion->activo
                ? 'Canción activada correctamente'
                : 'Canción desactivada correctamente',
            'cancion' => $cancion,
        ], 200);
    });
}

    public function delete(Cantante $cantante, int $idcancion)
    {
        $profesoree = $cantante->canciones()->find($idcancion);

        if (!$profesoree) {
            return response()->json([
                'mensaje' => 'Cancion no encontrada para este cantante'
            ], 404);
        }

        $profesoree->delete();

        return response()->json([
            'mensaje' => 'Cancion eliminada correctamente',
        ], 200);
    }
}
