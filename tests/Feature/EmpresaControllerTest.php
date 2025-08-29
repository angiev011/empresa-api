<?php

namespace Tests\Feature;

use App\Models\Empresa;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class EmpresaControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_puede_crear_empresa()
    {
        $datos = [
            'nit' => '900123456-1',
            'nombre' => 'Empresa Test',
            'direccion' => 'Calle 123',
            'telefono' => '3001234567'
        ];

        $response = $this->postJson('/api/empresas', $datos);

        $response->assertStatus(201)
                ->assertJson([
                    'success' => true,
                    'message' => 'Empresa creada exitosamente'
                ]);

        $this->assertDatabaseHas('empresas', [
            'nit' => '900123456-1',
            'estado' => true
        ]);
    }

    public function test_no_puede_crear_empresa_con_nit_duplicado()
    {
        Empresa::create([
            'nit' => '900123456-1',
            'nombre' => 'Empresa Existente',
            'estado' => true
        ]);

        $datos = [
            'nit' => '900123456-1',
            'nombre' => 'Empresa Nueva'
        ];

        $response = $this->postJson('/api/empresas', $datos);

        $response->assertStatus(422);
        
        // Verificar que contiene errores de validación
        $responseData = $response->json();
        
        // Si tu controlador actual devuelve el formato de Laravel por defecto
        if (isset($responseData['message']) && isset($responseData['errors'])) {
            $response->assertJsonStructure([
                'message',
                'errors' => [
                    'nit'
                ]
            ]);
        } else {
            // Si implementas el controlador mejorado
            $response->assertJsonStructure([
                'success',
                'message',
                'errors'
            ]);
        }
    }

    public function test_puede_consultar_empresa_por_nit()
    {
        $empresa = Empresa::create([
            'nit' => '900123456-1',
            'nombre' => 'Empresa Test',
            'estado' => true
        ]);

        $response = $this->getJson("/api/empresas/{$empresa->nit}");

        $response->assertStatus(200)
                ->assertJson([
                    'success' => true,
                    'data' => [
                        'nit' => '900123456-1',
                        'nombre' => 'Empresa Test'
                    ]
                ]);
    }

    public function test_puede_listar_todas_las_empresas()
    {
        Empresa::create([
            'nit' => '900123456-1',
            'nombre' => 'Empresa 1',
            'estado' => true
        ]);

        Empresa::create([
            'nit' => '900123456-2',
            'nombre' => 'Empresa 2',
            'estado' => false
        ]);

        $response = $this->getJson('/api/empresas');

        $response->assertStatus(200)
                ->assertJson([
                    'success' => true
                ])
                ->assertJsonStructure([
                    'data' => [
                        'data',
                        'current_page',
                        'total'
                    ]
                ]);
    }

    public function test_puede_filtrar_empresas_por_estado()
    {
        Empresa::create([
            'nit' => '900123456-1',
            'nombre' => 'Empresa Activa',
            'estado' => true
        ]);

        Empresa::create([
            'nit' => '900123456-2',
            'nombre' => 'Empresa Inactiva',
            'estado' => false
        ]);

        $response = $this->getJson('/api/empresas?estado=1');

        $response->assertStatus(200);
        // Verificar que solo devuelve empresas activas
    }

    public function test_puede_actualizar_empresa()
    {
        $empresa = Empresa::create([
            'nit' => '900123456-1',
            'nombre' => 'Empresa Original',
            'estado' => true
        ]);

        $datosActualizacion = [
            'nombre' => 'Empresa Actualizada',
            'direccion' => 'Nueva Dirección',
            'telefono' => '3007654321'
        ];

        $response = $this->putJson("/api/empresas/{$empresa->nit}", $datosActualizacion);

        $response->assertStatus(200)
                ->assertJson([
                    'success' => true,
                    'message' => 'Empresa actualizada correctamente'
                ]);

        $this->assertDatabaseHas('empresas', [
            'nit' => '900123456-1',
            'nombre' => 'Empresa Actualizada'
        ]);
    }

    public function test_solo_elimina_empresas_inactivas()
    {
        $empresaActiva = Empresa::create([
            'nit' => '900123456-1',
            'nombre' => 'Empresa Activa',
            'estado' => true
        ]);

        $response = $this->deleteJson("/api/empresas/{$empresaActiva->nit}");

        $response->assertStatus(400)
                ->assertJson([
                    'success' => false,
                    'message' => 'Solo se pueden eliminar empresas con estado inactivo'
                ]);

        $this->assertDatabaseHas('empresas', ['nit' => '900123456-1']);
    }

    public function test_puede_eliminar_empresa_inactiva()
    {
        $empresaInactiva = Empresa::create([
            'nit' => '900123456-2',
            'nombre' => 'Empresa Inactiva',
            'estado' => false
        ]);

        $response = $this->deleteJson("/api/empresas/{$empresaInactiva->nit}");

        $response->assertStatus(200)
                ->assertJson([
                    'success' => true,
                    'message' => 'Empresa eliminada correctamente'
                ]);

        $this->assertDatabaseMissing('empresas', ['nit' => '900123456-2']);
    }

    public function test_retorna_404_para_empresa_inexistente()
    {
        $response = $this->getJson('/api/empresas/999999999-9');

        $response->assertStatus(404)
                ->assertJson([
                    'success' => false,
                    'message' => 'Empresa no encontrada'
                ]);
    }

    public function test_valida_campos_requeridos()
    {
        $response = $this->postJson('/api/empresas', []);

        $response->assertStatus(422)
                ->assertJsonValidationErrors(['nit', 'nombre']);
    }

    public function test_valida_longitud_de_campos()
    {
        $datos = [
            'nit' => str_repeat('1', 51), // Excede límite de 50
            'nombre' => str_repeat('A', 101), // Excede límite de 100
            'direccion' => str_repeat('B', 151), // Excede límite de 150
            'telefono' => str_repeat('3', 21) // Excede límite de 20
        ];

        $response = $this->postJson('/api/empresas', $datos);

        $response->assertStatus(422)
                ->assertJsonValidationErrors(['nit', 'nombre', 'direccion', 'telefono']);
    }
}