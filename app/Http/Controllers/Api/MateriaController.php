<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Materia;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use OpenApi\Spec as OA;

class MateriaController extends Controller
{
    /**
     * GET /api/materias
     *
     * Solo materias activas. Parámetro opcional: ?q=texto
     */
    #[OA\Operation(
        method: 'get',
        path: '/materias',
        operationId: 'listMaterias',
        summary: 'Listar materias activas',
        tags: ['Materias'],
        parameters: [
            new OA\Parameter(
                name: 'q',
                in: 'query',
                description: 'Filtra por nombre o descripción',
                schema: new OA\Schema(type: 'string')
            ),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Materias encontradas',
                content: new OA\MediaType(mediaType: 'application/json', schema: new OA\Schema(ref: '#/components/schemas/MateriaList'))
            ),
        ]
    )]
    public function index(Request $request): JsonResponse
    {
        $query = Materia::query()
            ->where('activo', 1)
            ->select(['id', 'nombre', 'slug', 'descripcion', 'icono']);

        if ($request->filled('q')) {
            $q = $request->input('q');
            $query->where(function ($sub) use ($q) {
                $sub->where('nombre', 'like', "%{$q}%")
                    ->orWhere('descripcion', 'like', "%{$q}%");
            });
        }

        $materias = $query->orderBy('nombre')->get();

        return response()->json([
            'data' => $materias,
        ]);
    }

    /**
     * GET /api/materias/{id}
     */
    #[OA\Operation(
        method: 'get',
        path: '/materias/{id}',
        operationId: 'showMateria',
        summary: 'Consultar una materia activa',
        tags: ['Materias'],
        parameters: [
            new OA\Parameter(
                name: 'id',
                in: 'path',
                required: true,
                schema: new OA\Schema(type: 'integer', minimum: 1)
            ),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Materia encontrada',
                content: new OA\MediaType(mediaType: 'application/json', schema: new OA\Schema(ref: '#/components/schemas/MateriaResource'))
            ),
            new OA\Response(
                response: 404,
                description: 'Materia no encontrada',
                content: new OA\MediaType(mediaType: 'application/json', schema: new OA\Schema(ref: '#/components/schemas/ErrorResponse'))
            ),
        ]
    )]
    public function show(int $id): JsonResponse
    {
        $materia = Materia::where('activo', 1)
            ->select(['id', 'nombre', 'slug', 'descripcion', 'icono'])
            ->findOrFail($id);

        return response()->json([
            'data' => $materia,
        ]);
    }
}
