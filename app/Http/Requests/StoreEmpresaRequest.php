<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreEmpresaRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'nit' => [
                'required',
                'string',
                'max:50',
                'unique:empresas,nit',
                'regex:/^[0-9]{8,15}-[0-9kK]$/' // Formato NIT colombiano
            ],
            'nombre' => [
                'required',
                'string',
                'max:100',
                'min:3'
            ],
            'direccion' => [
                'nullable',
                'string',
                'max:150',
                'min:5'
            ],
            'telefono' => [
                'nullable',
                'string',
                'max:20',
                'min:7',
                'regex:/^[\d\s\-\+\(\)]+$/' // Solo números, espacios y símbolos comunes
            ],
        ];
    }

    /**
     * Get custom error messages for validation rules.
     */
    public function messages(): array
    {
        return [
            'nit.required' => 'El NIT es obligatorio.',
            'nit.unique' => 'Ya existe una empresa registrada con este NIT.',
            'nit.regex' => 'El formato del NIT no es válido. Debe ser como: 900123456-1',
            'nombre.required' => 'El nombre de la empresa es obligatorio.',
            'nombre.min' => 'El nombre debe tener al menos 3 caracteres.',
            'nombre.max' => 'El nombre no puede exceder 100 caracteres.',
            'direccion.min' => 'La dirección debe tener al menos 5 caracteres.',
            'direccion.max' => 'La dirección no puede exceder 150 caracteres.',
            'telefono.min' => 'El teléfono debe tener al menos 7 caracteres.',
            'telefono.max' => 'El teléfono no puede exceder 20 caracteres.',
            'telefono.regex' => 'El formato del teléfono no es válido.',
        ];
    }

    /**
     * Get custom attributes for validator errors.
     */
    public function attributes(): array
    {
        return [
            'nit' => 'NIT',
            'nombre' => 'nombre de la empresa',
            'direccion' => 'dirección',
            'telefono' => 'teléfono',
        ];
    }
}