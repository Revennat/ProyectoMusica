<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;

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
        'name'     => ['required', 'string', 'max:255'],
        'email'    => ['required', 'email', 'max:255', 'unique:users,email'],
        'password' => ['required', 'string', 'min:8', 'confirmed'],
    ]);

    $usuario = new User();
    $usuario->name = $datos['name'];
    $usuario->email = $datos['email'];
    $usuario->password = Hash::make($datos['password']);
    $usuario->save();

    return response()->json([
        'message' => 'Usuario registrado correctamente.',
        'user' => $usuario->only(['id', 'name', 'email']),
    ], 201);
})->middleware('throttle:5,1');

Route::middleware('auth:api')->group(function () {
        Route::get('/user', function (Request $request) {
            return $request->user();
        });

        // Coloca aquí tus rutas de artistas y canciones que deban pedir token.
});
