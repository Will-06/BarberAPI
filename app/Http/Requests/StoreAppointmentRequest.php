<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreAppointmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->isClient();
    }

    public function rules(): array
    {
        return [
            'haircut_id' => 'nullable|exists:haircuts,id',
            'custom_image_url' => 'nullable|required_without:haircut_id|url|max:500',
            'custom_description' => 'nullable|required_without:haircut_id|string|max:1000',
            'appointment_date' => 'required|date|after:today',
        ];
    }

    public function messages(): array
    {
        return [
            'haircut_id.exists' => 'El corte seleccionado no existe',
            'custom_image_url.required_without' => 'La imagen personalizada es requerida cuando no se selecciona un corte',
            'custom_description.required_without' => 'La descripción personalizada es requerida cuando no se selecciona un corte',
            'appointment_date.required' => 'La fecha de la cita es obligatoria',
            'appointment_date.after' => 'La fecha de la cita debe ser futura',
        ];
    }
}