<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SearchReservaRequest extends FormRequest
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
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'fecha_reserva' => 'required|date|after_or_equal:today',
        ];
    }

	/**
     * Mensajes de error personalizados para cada regla.
     */
    public function messages(): array
    {
        return [
            'fecha_reserva.required'          => 'Por favor, selecciona una fecha para buscar.',
            'fecha_reserva.date'              => 'La fecha introducida no es válida.',
            'fecha_reserva.after_or_equal'    => 'La fecha debe ser hoy o una fecha futura.',
        ];
    }
}
