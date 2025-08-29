<?php

namespace App\Http\Controllers;

use App\Services\EmpresaService;
use App\Http\Requests\StoreEmpresaRequest;
use App\Http\Requests\UpdateEmpresaRequest;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Validation\ValidationException;

class EmpresaController extends Controller
{
    protected EmpresaService $empresaService;

    public function __construct(EmpresaService $empresaService)
    {
        $this->empresaService = $empresaService;
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): JsonResponse
    {
        try {
            $filters = $request->only(['estado', 'nombre']);
            
            if (isset($filters['estado'])) {
                $filters['estado'] = $request->boolean('estado');
            }

            $perPage = $request->get('per_page', 10);
            $empresas = $this->empresaService->getAllEmpresas($filters, $perPage);

            return $this->successResponse($empresas, 'Lista de empresas obtenida correctamente');
        } catch (\Exception $e) {
            return $this->errorResponse('Error al obtener las empresas', $e->getMessage(), 500);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreEmpresaRequest $request): JsonResponse
    {
        try {
            $empresa = $this->empresaService->createEmpresa($request->validated());

            return $this->successResponse($empresa, 'Empresa creada exitosamente', 201);
        } catch (\Exception $e) {
            return $this->errorResponse('Error al crear la empresa', $e->getMessage(), 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $nit): JsonResponse
    {
        try {
            $empresa = $this->empresaService->getEmpresaByNit($nit);

            return $this->successResponse($empresa, 'Empresa obtenida correctamente');
        } catch (ModelNotFoundException $e) {
            return $this->errorResponse('Empresa no encontrada', null, 404);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateEmpresaRequest $request, string $nit): JsonResponse
    {
        try {
            $empresa = $this->empresaService->updateEmpresa($nit, $request->validated());

            return $this->successResponse($empresa, 'Empresa actualizada correctamente');
        } catch (ModelNotFoundException $e) {
            return $this->errorResponse('Empresa no encontrada', null, 404);
        } catch (\Exception $e) {
            return $this->errorResponse('Error al actualizar la empresa', $e->getMessage(), 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $nit): JsonResponse
    {
        try {
            $this->empresaService->deleteEmpresa($nit);

            return $this->successResponse(null, 'Empresa eliminada correctamente');
        } catch (ModelNotFoundException $e) {
            return $this->errorResponse('Empresa no encontrada', null, 404);
        } catch (\InvalidArgumentException $e) {
            return $this->errorResponse($e->getMessage(), null, 400);
        } catch (\Exception $e) {
            return $this->errorResponse('Error al eliminar la empresa', $e->getMessage(), 500);
        }
    }

    /**
     * Toggle empresa status
     */
    public function toggleStatus(string $nit): JsonResponse
    {
        try {
            $empresa = $this->empresaService->toggleEmpresaEstado($nit);

            $mensaje = $empresa->estado ? 'Empresa activada correctamente' : 'Empresa desactivada correctamente';

            return $this->successResponse($empresa, $mensaje);
        } catch (ModelNotFoundException $e) {
            return $this->errorResponse('Empresa no encontrada', null, 404);
        } catch (\Exception $e) {
            return $this->errorResponse('Error al cambiar el estado de la empresa', $e->getMessage(), 500);
        }
    }

    /**
     * Helper method para respuestas exitosas
     */
    private function successResponse($data, string $message, int $status = 200): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => $data,
            'message' => $message,
        ], $status);
    }

    /**
     * Helper method para respuestas de error
     */
    private function errorResponse(string $message, ?string $error = null, int $status = 500): JsonResponse
    {
        $response = [
            'success' => false,
            'message' => $message,
        ];

        if ($error) {
            $response['error'] = $error;
        }

        return response()->json($response, $status);
    }
}