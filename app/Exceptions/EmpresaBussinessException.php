<?php

namespace App\Exceptions;

use Exception;

/**
 * Excepción personalizada para errores de negocio de empresas
 */
class EmpresaBusinessException extends Exception
{
    protected $errors;

    public function __construct(string $message, array $errors = [], int $code = 400)
    {
        parent::__construct($message, $code);
        $this->errors = $errors;
    }

    public function getErrors(): array
    {
        return $this->errors;
    }

    /**
     * Render the exception as an HTTP response.
     */
    public function render($request)
    {
        $response = [
            'success' => false,
            'message' => $this->getMessage(),
        ];

        if (!empty($this->errors)) {
            $response['errors'] = $this->errors;
        }

        return response()->json($response, $this->getCode());
    }
}

/**
 * Excepción para empresas no encontradas
 */
class EmpresaNotFoundException extends EmpresaBusinessException
{
    public function __construct(string $nit = null)
    {
        $message = $nit 
            ? "No se encontró la empresa con NIT: {$nit}" 
            : "Empresa no encontrada";
            
        parent::__construct($message, [], 404);
    }
}

/**
 * Excepción para validaciones de estado de empresa
 */
class EmpresaStatusException extends EmpresaBusinessException
{
    public function __construct(string $message, int $code = 422)
    {
        parent::__construct($message, [], $code);
    }
}

/**
 * Excepción para NITs duplicados
 */
class DuplicateNitException extends EmpresaBusinessException
{
    public function __construct(string $nit)
    {
        parent::__construct("Ya existe una empresa registrada con el NIT: {$nit}", ['nit' => ['El NIT ya está registrado']], 422);
    }
}