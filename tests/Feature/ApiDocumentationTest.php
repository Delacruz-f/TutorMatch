<?php

namespace Tests\Feature;

use Tests\TestCase;

class ApiDocumentationTest extends TestCase
{
    public function test_swagger_ui_and_openapi_spec_are_available(): void
    {
        $this->get('/api/documentation')->assertOk();
        $this->get('/docs/asset/swagger-ui.css')->assertOk();

        $this->getJson('/docs')
            ->assertOk()
            ->assertJsonPath('info.title', 'TutorMatch API')
            ->assertJsonPath('paths./login.post.operationId', 'login')
            ->assertJsonPath('paths./user.get.security.0.bearerAuth', [])
            ->assertJsonStructure([
                'paths' => [
                    '/login',
                    '/user',
                    '/logout',
                    '/materias',
                    '/materias/{id}',
                    '/tutores',
                    '/tutores/{id}',
                ],
            ]);
    }
}
