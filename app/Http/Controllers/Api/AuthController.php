<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    /**
     * Iniciar Sesión y emitir Token Bearer
     */
    public function login(Request $request)
    {
        // 1. Validar los datos de entrada
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // 2. Verificar credenciales
        if (!Auth::attempt($request->only('email', 'password'))) {
            return response()->json([
                'message' => 'Las credenciales proporcionadas son incorrectas.'
            ], 401); // 401: Unauthorized (Tu frontend leerá esto para mostrar el mensaje rojo)
        }

        // 3. Obtener el usuario autenticado
        $user = User::where('email', $request->email)->firstOrFail();

        // 4. (Opcional - Buena práctica) Revocar tokens anteriores de este usuario por seguridad
        $user->tokens()->delete();

        // 5. Generar el nuevo Token de acceso
        $token = $user->createToken('vicnell_auth_token')->plainTextToken;

        // 6. Retornar respuesta al Frontend en el formato exacto que espera tu Login.tsx
        return response()->json([
            'message' => 'Bienvenido al Sistema Vicnell',
            'token' => $token,
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
            ]
        ], 200);
    }

    /**
     * Cerrar Sesión (Destruye el Token en la Base de Datos)
     */
    public function logout(Request $request)
    {
        // Revoca únicamente el token que el usuario está usando en ese momento
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'message' => 'Sesión cerrada correctamente'
        ], 200);
    }

    /**
     * Obtener datos del usuario logueado actualmente (Filtro de seguridad)
     */
    public function me(Request $request)
    {
        return response()->json($request->user(), 200);
    }
}