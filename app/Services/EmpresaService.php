<?php

namespace App\Services;

use App\Models\Empresa;
use App\Http\Requests\StoreEmpresaRequest;
use App\Http\Requests\UpdateEmpresaRequest;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Pagination\LengthAwarePaginator;

class EmpresaService
{
    /**
     * Obtiene todas las empresas con filtros opcionales
     */
    public function getAllEmpresas(array $filters = [], int $perPage = 10): LengthAwarePaginator
    {
        $query = Empresa::query();

        if (isset($filters['estado'])) {
            $query->where('estado', $filters['estado']);
        }

        if (isset($filters['nombre'])) {
            $query->where('nombre', 'like', "%{$filters['nombre']}%");
        }

        return $query->orderBy('nombre')->paginate($perPage);
    }

    /**
     * Crea una nueva empresa
     */
    public function createEmpresa(array $data): Empresa
    {
        // El estado siempre se establece como activo por defecto
        $data['estado'] = true;
        
        return Empresa::create($data);
    }

    /**
     * Obtiene una empresa por su NIT
     */
    public function getEmpresaByNit(string $nit): Empresa
    {
        $empresa = Empresa::find($nit);
        
        if (!$empresa) {
            throw new ModelNotFoundException('Empresa no encontrada');
        }
        
        return $empresa;
    }

    /**
     * Actualiza una empresa existente
     */
    public function updateEmpresa(string $nit, array $data): Empresa
    {
        $empresa = $this->getEmpresaByNit($nit);
        
        $empresa->update($data);
        
        return $empresa->fresh();
    }

    /**
     * Elimina una empresa (solo si está inactiva)
     */
    public function deleteEmpresa(string $nit): bool
    {
        $empresa = $this->getEmpresaByNit($nit);
        
        if ($empresa->estado) {
            throw new \InvalidArgumentException('Solo se pueden eliminar empresas con estado inactivo');
        }
        
        return $empresa->delete();
    }

    /**
     * Verifica si un NIT ya existe
     */
    public function nitExists(string $nit): bool
    {
        return Empresa::where('nit', $nit)->exists();
    }

    /**
     * Cambia el estado de una empresa
     */
    public function toggleEmpresaEstado(string $nit): Empresa
    {
        $empresa = $this->getEmpresaByNit($nit);
        
        $empresa->update(['estado' => !$empresa->estado]);
        
        return $empresa->fresh();
    }
}