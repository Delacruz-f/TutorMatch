<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use OpenApi\Spec as OA;

class AuthController extends Controller
{
    /**
     * Login por API: devuelve un token Sanctum.
     *
     * POST /api/login
     * { "email": "...", "password": "...", "device_name": "..." }
     */
    #[OA\Operation(
        method: 'post',
        path: '/login',
        operationId: 'login',
        summary: 'Iniciar sesión y obtener un token Sanctum',
        tags: ['Autenticación'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\MediaType(
                mediaType: 'application/json',
                schema: new OA\Schema(
                    type: 'object',
                    required: ['email', 'password'],
                    properties: [
                        new OA\Property(property: 'email', schema: new OA\Schema(type: 'string', format: 'email')),
                        new OA\Property(property: 'password', schema: new OA\Schema(type: 'string', format: 'password')),
                        new OA\Property(property: 'device_name', schema: new OA\Schema(type: 'string', nullable: true, maxLength: 255)),
                    ]
                )
            )
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: 'Token creado correctamente',
                content: new OA\MediaType(mediaType: 'application/json', schema: new OA\Schema(ref: '#/components/schemas/LoginResponse'))
            ),
            new OA\Response(
                response: 403,
                description: 'Cuenta suspendida o correo sin verificar',
                content: new OA\MediaType(mediaType: 'application/json', schema: new OA\Schema(ref: '#/components/schemas/ErrorResponse'))
            ),
            new OA\Response(
                response: 422,
                description: 'Credenciales inválidas o datos de entrada no válidos',
                content: new OA\MediaType(mediaType: 'application/json', schema: new OA\Schema(ref: '#/components/schemas/ErrorResponse'))
            ),
        ]
    )]
    public function login(Request $request): JsonResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
            'device_name' => ['nullable', 'string', 'max:255'],
        ]);

        $user = User::where('email', $credentials['email'])->first();

        if (!$user || !Hash::check($credentials['password'], $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['Las credenciales no coinciden con nuestros registros.'],
            ]);
        }

        if ($user->estado === 'suspendido') {
            return response()->json([
                'message' => 'Tu cuenta está suspendida. Contacta al administrador.',
            ], 403);
        }

        if (!$user->hasVerifiedEmail()) {
            return response()->json([
                'message' => 'Debes verificar tu correo electrónico antes de usar la API.',
            ], 403);
        }

        $deviceName = $credentials['device_name'] ?? 'api-client';
        $token = $user->createToken($deviceName)->plainTextToken;

        return response()->json([
            'token' => $token,
            'token_type' => 'Bearer',
            'user' => [
                'id' => $user->id,
                'nombre' => $user->nombre,
                'apellido' => $user->apellido,
                'email' => $user->email,
                'rol' => $user->rol,
            ],
        ]);
    }

    /**
     * Usuario autenticado por el token.
     *
     * GET /api/user (auth:sanctum)
     */
    #[OA\Operation(
        method: 'get',
        path: '/user',
        operationId: 'getAuthenticatedUser',
        summary: 'Consultar el usuario del token',
        tags: ['Autenticación'],
        security: [new OA\Security\Requirement(scheme: 'bearerAuth')],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Usuario autenticado',
                content: new OA\MediaType(mediaType: 'application/json', schema: new OA\Schema(ref: '#/components/schemas/UserSummary'))
            ),
            new OA\Response(
                response: 401,
                description: 'Token ausente o inválido',
                content: new OA\MediaType(mediaType: 'application/json', schema: new OA\Schema(ref: '#/components/schemas/ErrorResponse'))
            ),
        ]
    )]
    public function user(Request $request): JsonResponse
    {
        $user = $request->user();

        return response()->json([
            'id' => $user->id,
            'nombre' => $user->nombre,
            'apellido' => $user->apellido,
            'email' => $user->email,
            'rol' => $user->rol,
            'estado' => $user->estado,
            'email_verified_at' => $user->email_verified_at,
        ]);
    }

    /**
     * Logout: revoca SOLO el token usado en la petición.
     *
     * POST /api/logout (auth:sanctum)
     */
    #[OA\Operation(
        method: 'post',
        path: '/logout',
        operationId: 'logout',
        summary: 'Cerrar sesión y revocar el token actual',
        tags: ['Autenticación'],
        security: [new OA\Security\Requirement(scheme: 'bearerAuth')],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Sesión cerrada',
                content: new OA\MediaType(mediaType: 'application/json', schema: new OA\Schema(ref: '#/components/schemas/ApiMessage'))
            ),
            new OA\Response(
                response: 401,
                description: 'Token ausente o inválido',
                content: new OA\MediaType(mediaType: 'application/json', schema: new OA\Schema(ref: '#/components/schemas/ErrorResponse'))
            ),
        ]
    )]
    public function logout(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'message' => 'Sesión cerrada correctamente.',
        ]);
    }
}
