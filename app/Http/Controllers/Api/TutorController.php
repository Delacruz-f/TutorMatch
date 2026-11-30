<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Tutor;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use OpenApi\Spec as OA;

class TutorController extends Controller
{
    /**
     * GET /api/tutores
     *
     * Filtros opcionales: materia_id, precio_max, calificacion_min, dia_semana.
     */
    #[OA\Operation(
        method: 'get',
        path: '/tutores',
        operationId: 'listTutores',
        summary: 'Listar tutores aprobados',
        tags: ['Tutores'],
        parameters: [
            new OA\Parameter(
                name: 'materia_id',
                in: 'query',
                description: 'Filtra por identificador de materia',
                schema: new OA\Schema(type: 'integer', minimum: 1)
            ),
            new OA\Parameter(
                name: 'precio_max',
                in: 'query',
                description: 'Precio máximo por hora',
                schema: new OA\Schema(type: 'number', minimum: 0)
            ),
            new OA\Parameter(
                name: 'calificacion_min',
                in: 'query',
                description: 'Calificación mínima (0 a 5)',
                schema: new OA\Schema(type: 'number', minimum: 0, maximum: 5)
            ),
            new OA\Parameter(
                name: 'dia_semana',
                in: 'query',
                description: 'Día de disponibilidad (1 a 7)',
                schema: new OA\Schema(type: 'integer', minimum: 1, maximum: 7)
            ),
            new OA\Parameter(
                name: 'page',
                in: 'query',
                description: 'Página de resultados',
                schema: new OA\Schema(type: 'integer', minimum: 1, default: 1)
            ),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Tutores encontrados',
                content: new OA\MediaType(mediaType: 'application/json', schema: new OA\Schema(ref: '#/components/schemas/TutorList'))
            ),
            new OA\Response(
                response: 422,
                description: 'Filtros no válidos',
                content: new OA\MediaType(mediaType: 'application/json', schema: new OA\Schema(ref: '#/components/schemas/ErrorResponse'))
            ),
        ]
    )]
    public function index(Request $request): JsonResponse
    {
        $request->validate([
            'materia_id' => ['nullable', 'integer', 'exists:materias,id'],
            'precio_max' => ['nullable', 'numeric', 'min:0'],
            'calificacion_min' => ['nullable', 'numeric', 'between:0,5'],
            'dia_semana' => ['nullable', 'integer', 'between:1,7'],
        ]);

        $query = Tutor::with(['user:id,nombre,apellido,foto', 'materias:id,nombre,slug', 'disponibilidades'])
            ->where('aprobacion', 'aprobado')
            ->whereHas('user', function ($q) {
                $q->where('estado', 'activo');
            });

        if ($request->filled('materia_id')) {
            $query->whereHas('materias', function ($q) use ($request) {
                $q->where('materias.id', $request->materia_id);
            });
        }

        if ($request->filled('precio_max')) {
            $query->where('precio_hora', '<=', $request->precio_max);
        }

        if ($request->filled('calificacion_min')) {
            $query->where('calificacion_promedio', '>=', $request->calificacion_min);
        }

        if ($request->filled('dia_semana')) {
            $query->whereHas('disponibilidades', function ($q) use ($request) {
                $q->where('dia_semana', $request->dia_semana);
            });
        }

        $tutores = $query->orderBy('calificacion_promedio', 'desc')
            ->orderBy('id')
            ->paginate(15);

        return response()->json([
            'data' => $tutores->getCollection()
                ->map(fn (Tutor $tutor) => $this->publicData($tutor))
                ->values(),
            'meta' => [
                'current_page' => $tutores->currentPage(),
                'per_page' => $tutores->perPage(),
                'total' => $tutores->total(),
                'last_page' => $tutores->lastPage(),
            ],
        ]);
    }

    /**
     * GET /api/tutores/{id}
     */
    #[OA\Operation(
        method: 'get',
        path: '/tutores/{id}',
        operationId: 'showTutor',
        summary: 'Consultar un tutor aprobado',
        tags: ['Tutores'],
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
                description: 'Tutor encontrado',
                content: new OA\MediaType(mediaType: 'application/json', schema: new OA\Schema(ref: '#/components/schemas/TutorResource'))
            ),
            new OA\Response(
                response: 404,
                description: 'Tutor no encontrado',
                content: new OA\MediaType(mediaType: 'application/json', schema: new OA\Schema(ref: '#/components/schemas/ErrorResponse'))
            ),
        ]
    )]
    public function show(int $id): JsonResponse
    {
        $tutor = Tutor::with(['user:id,nombre,apellido,foto,biografia', 'materias:id,nombre,slug', 'disponibilidades'])
            ->where('aprobacion', 'aprobado')
            ->whereHas('user', function ($q) {
                $q->where('estado', 'activo');
            })
            ->findOrFail($id);

        return response()->json([
            'data' => $this->publicData($tutor),
        ]);
    }

    /**
     * Datos públicos de un tutor: sin email, teléfono, DNI, CV ni datos de pagos.
     *
     * @return array<string, mixed>
     */
    private function publicData(Tutor $tutor): array
    {
        return [
            'id' => $tutor->id,
            'nombre' => $tutor->user?->nombre,
            'apellido' => $tutor->user?->apellido,
            'foto' => $tutor->user?->foto,
            'biografia' => $tutor->user?->biografia,
            'universidad' => $tutor->universidad,
            'carrera' => $tutor->carrera,
            'precio_hora' => $tutor->precio_hora,
            'calificacion_promedio' => $tutor->calificacion_promedio,
            'total_resenas' => $tutor->total_resenas,
            'plan' => $tutor->plan,
            'materias' => $tutor->materias->map(fn ($m) => [
                'id' => $m->id,
                'nombre' => $m->nombre,
                'slug' => $m->slug,
            ])->values(),
            'disponibilidades' => $tutor->disponibilidades->map(fn ($d) => [
                'dia_semana' => $d->dia_semana,
                'hora_inicio' => $d->hora_inicio,
                'hora_fin' => $d->hora_fin,
            ])->values(),
        ];
    }
}
