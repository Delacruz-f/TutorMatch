<?php

namespace App\OpenApi;

use OpenApi\Spec as OA;

#[OA\Info(
    title: 'TutorMatch API',
    version: '1.0.0',
    description: 'API REST de TutorMatch. Los endpoints protegidos usan tokens Bearer de Laravel Sanctum.'
)]
#[OA\Server(url: '/api', description: 'API TutorMatch')]
#[OA\Security\Scheme(
    component: 'bearerAuth',
    type: 'http',
    scheme: 'bearer',
    bearerFormat: 'Sanctum'
)]
#[OA\Schema(
    component: 'ErrorResponse',
    type: 'object',
    properties: [
        new OA\Property(property: 'message', schema: new OA\Schema(type: 'string')),
        new OA\Property(
            property: 'errors',
            schema: new OA\Schema(
                type: 'object',
                additionalProperties: new OA\Schema(
                    type: 'array',
                    items: new OA\Schema(type: 'string')
                )
            )
        ),
    ]
)]
#[OA\Schema(
    component: 'Materia',
    type: 'object',
    properties: [
        new OA\Property(property: 'id', schema: new OA\Schema(type: 'integer')),
        new OA\Property(property: 'nombre', schema: new OA\Schema(type: 'string')),
        new OA\Property(property: 'slug', schema: new OA\Schema(type: 'string')),
        new OA\Property(property: 'descripcion', schema: new OA\Schema(type: 'string', nullable: true)),
        new OA\Property(property: 'icono', schema: new OA\Schema(type: 'string', nullable: true)),
    ]
)]
#[OA\Schema(
    component: 'MateriaList',
    type: 'object',
    properties: [
        new OA\Property(
            property: 'data',
            schema: new OA\Schema(
                type: 'array',
                items: new OA\Schema(ref: '#/components/schemas/Materia')
            )
        ),
    ]
)]
#[OA\Schema(
    component: 'MateriaResource',
    type: 'object',
    properties: [
        new OA\Property(property: 'data', schema: new OA\Schema(ref: '#/components/schemas/Materia')),
    ]
)]
#[OA\Schema(
    component: 'UserSummary',
    type: 'object',
    properties: [
        new OA\Property(property: 'id', schema: new OA\Schema(type: 'integer')),
        new OA\Property(property: 'nombre', schema: new OA\Schema(type: 'string')),
        new OA\Property(property: 'apellido', schema: new OA\Schema(type: 'string')),
        new OA\Property(property: 'email', schema: new OA\Schema(type: 'string', format: 'email')),
        new OA\Property(property: 'rol', schema: new OA\Schema(type: 'string')),
        new OA\Property(property: 'estado', schema: new OA\Schema(type: 'string')),
        new OA\Property(
            property: 'email_verified_at',
            schema: new OA\Schema(type: 'string', format: 'date-time', nullable: true)
        ),
    ]
)]
#[OA\Schema(
    component: 'LoginUser',
    type: 'object',
    properties: [
        new OA\Property(property: 'id', schema: new OA\Schema(type: 'integer')),
        new OA\Property(property: 'nombre', schema: new OA\Schema(type: 'string')),
        new OA\Property(property: 'apellido', schema: new OA\Schema(type: 'string')),
        new OA\Property(property: 'email', schema: new OA\Schema(type: 'string', format: 'email')),
        new OA\Property(property: 'rol', schema: new OA\Schema(type: 'string')),
    ]
)]
#[OA\Schema(
    component: 'LoginResponse',
    type: 'object',
    properties: [
        new OA\Property(property: 'token', schema: new OA\Schema(type: 'string')),
        new OA\Property(property: 'token_type', schema: new OA\Schema(type: 'string', example: 'Bearer')),
        new OA\Property(property: 'user', schema: new OA\Schema(ref: '#/components/schemas/LoginUser')),
    ]
)]
#[OA\Schema(
    component: 'ApiMessage',
    type: 'object',
    properties: [
        new OA\Property(property: 'message', schema: new OA\Schema(type: 'string')),
    ]
)]
#[OA\Schema(
    component: 'TutorMateria',
    type: 'object',
    properties: [
        new OA\Property(property: 'id', schema: new OA\Schema(type: 'integer')),
        new OA\Property(property: 'nombre', schema: new OA\Schema(type: 'string')),
        new OA\Property(property: 'slug', schema: new OA\Schema(type: 'string')),
    ]
)]
#[OA\Schema(
    component: 'Disponibilidad',
    type: 'object',
    properties: [
        new OA\Property(property: 'dia_semana', schema: new OA\Schema(type: 'integer', minimum: 1, maximum: 7)),
        new OA\Property(property: 'hora_inicio', schema: new OA\Schema(type: 'string')),
        new OA\Property(property: 'hora_fin', schema: new OA\Schema(type: 'string')),
    ]
)]
#[OA\Schema(
    component: 'Tutor',
    type: 'object',
    properties: [
        new OA\Property(property: 'id', schema: new OA\Schema(type: 'integer')),
        new OA\Property(property: 'nombre', schema: new OA\Schema(type: 'string', nullable: true)),
        new OA\Property(property: 'apellido', schema: new OA\Schema(type: 'string', nullable: true)),
        new OA\Property(property: 'foto', schema: new OA\Schema(type: 'string', nullable: true)),
        new OA\Property(property: 'biografia', schema: new OA\Schema(type: 'string', nullable: true)),
        new OA\Property(property: 'universidad', schema: new OA\Schema(type: 'string', nullable: true)),
        new OA\Property(property: 'carrera', schema: new OA\Schema(type: 'string', nullable: true)),
        new OA\Property(property: 'precio_hora', schema: new OA\Schema(type: 'number')),
        new OA\Property(property: 'calificacion_promedio', schema: new OA\Schema(type: 'number')),
        new OA\Property(property: 'total_resenas', schema: new OA\Schema(type: 'integer')),
        new OA\Property(property: 'plan', schema: new OA\Schema(type: 'string')),
        new OA\Property(
            property: 'materias',
            schema: new OA\Schema(
                type: 'array',
                items: new OA\Schema(ref: '#/components/schemas/TutorMateria')
            )
        ),
        new OA\Property(
            property: 'disponibilidades',
            schema: new OA\Schema(
                type: 'array',
                items: new OA\Schema(ref: '#/components/schemas/Disponibilidad')
            )
        ),
    ]
)]
#[OA\Schema(
    component: 'TutorPage',
    type: 'object',
    properties: [
        new OA\Property(property: 'current_page', schema: new OA\Schema(type: 'integer')),
        new OA\Property(property: 'per_page', schema: new OA\Schema(type: 'integer')),
        new OA\Property(property: 'total', schema: new OA\Schema(type: 'integer')),
        new OA\Property(property: 'last_page', schema: new OA\Schema(type: 'integer')),
    ]
)]
#[OA\Schema(
    component: 'TutorList',
    type: 'object',
    properties: [
        new OA\Property(
            property: 'data',
            schema: new OA\Schema(
                type: 'array',
                items: new OA\Schema(ref: '#/components/schemas/Tutor')
            )
        ),
        new OA\Property(property: 'meta', schema: new OA\Schema(ref: '#/components/schemas/TutorPage')),
    ]
)]
#[OA\Schema(
    component: 'TutorResource',
    type: 'object',
    properties: [
        new OA\Property(property: 'data', schema: new OA\Schema(ref: '#/components/schemas/Tutor')),
    ]
)]
final class ApiDocumentation
{
}
