<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CantanteController;
use App\Http\Controllers\CancionController;

Route::post('/login', function (Request $request) {
        $credenciales = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $token = Auth::guard('api')->attempt($credenciales);

        if (!$token) {
            return response()->json(['message' => 'Credenciales incorrectas'], 401);
        }

        return response()->json([
            'message' => 'Inicio de sesión exitoso',
            'access_token' => $token,
            'token_type' => 'Bearer',
        ]);
})->middleware('throttle:5,1');

Route::post('/register', function (Request $request) {
    $datos = $request->validate([
        'nombre'     => ['required', 'string', 'max:255'],
        'email'    => ['required', 'email', 'max:255', 'unique:users,email'],
        'password' => ['required', 'string', 'min:8', 'confirmed'],
    ]);

    $usuario = new User();
    $usuario->nombre = $datos['nombre'];
    $usuario->email = $datos['email'];
    $usuario->password = Hash::make($datos['password']);
    $usuario->save();

    return response()->json([
        'message' => 'Usuario registrado correctamente.',
        'user' => $usuario->only(['id', 'nombre', 'email']),
    ], 201);
})->middleware('throttle:5,1');

Route::middleware('auth:api')->group(function () {
        Route::get('/user', function (Request $request) {
            return $request->user();
        });

        Route::post('/logout', function (Request $request) {
            Auth::guard('api')->logout();
            return response()->json(['message' => 'Cierre de sesión exitoso']);
        });

        Route::get('/cantantes', [App\Http\Controllers\CantanteController::class, 'readAll']);
        Route::get('/cantantes/{id}', [App\Http\Controllers\CantanteController::class, 'readOne']);
        Route::post('/cantantes', [App\Http\Controllers\CantanteController::class, 'store']);
        Route::put('/cantantes/{id}', [App\Http\Controllers\CantanteController::class, 'update']);
        Route::patch('/cantantes/{id}/toggle-active', [App\Http\Controllers\CantanteController::class, 'toggleActive']);
        Route::delete('/cantantes/{id}', [App\Http\Controllers\CantanteController::class, 'delete']);

        Route::get('/canciones', [App\Http\Controllers\CancionController::class, 'readAll']);
        Route::get('/cantantes/{cantante}/canciones', [App\Http\Controllers\CancionController::class, 'readAllbyCantante']);
        Route::get('/canciones/obtener-duracion/{orden}', [App\Http\Controllers\CancionController::class,'readAllByDuracionGlobal',])
            ->where('orden', 'asc|desc');
        Route::get('/cantantes/{cantante}/canciones/{idcancion}', [App\Http\Controllers\CancionController::class, 'readOne']);
        Route::post('/cantantes/{cantante}/canciones', [App\Http\Controllers\CancionController::class, 'store']);
        Route::put('/cantantes/{cantante}/canciones/{idcancion}', [App\Http\Controllers\CancionController::class, 'update']);
        Route::patch('/cantantes/{cantante}/canciones/{idcancion}/toggle-active', [App\Http\Controllers\CancionController::class, 'toggleActive']);
        Route::delete('/cantantes/{cantante}/canciones/{idcancion}', [App\Http\Controllers\CancionController::class, 'delete']);
});
