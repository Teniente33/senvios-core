<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class WalletRechargeRequest extends FormRequest
{
    /**
     * Autoriza al usuario autenticado a enviar la solicitud.
     */
    public function authorize(): bool
    {
        return auth()->check();
    }

    /**
     * Reglas de validación para solicitud de recarga.
     */
    public function rules(): array
    {
        return [
            'amount' => [
                'required',
                'numeric',
                'min:100',
            ],

            'reference' => [
                'nullable',
                'string',
                'max:255',
            ],

            'receipt_file' => [
                'nullable',
                'file',
                'mimes:jpg,jpeg,png,pdf',
                'max:5120',
            ],

            'notes' => [
                'nullable',
                'string',
            ],
        ];
    }

    /**
     * Mensajes personalizados.
     */
    public function messages(): array
    {
        return [
            'amount.required' => 'El monto es obligatorio.',
            'amount.numeric' => 'El monto debe ser numérico.',
            'amount.min' => 'La recarga mínima es de $100.00 MXN.',

            'reference.max' => 'La referencia no debe exceder 255 caracteres.',

            'receipt_file.file' => 'El comprobante debe ser un archivo válido.',
            'receipt_file.mimes' => 'El comprobante debe ser JPG, JPEG, PNG o PDF.',
            'receipt_file.max' => 'El comprobante no debe pesar más de 5 MB.',
        ];
    }
}
