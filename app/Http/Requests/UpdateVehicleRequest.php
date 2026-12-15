<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateVehicleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'vehicle_no' => 'required|string|max:50',
            'vehicle_type' => 'sometimes|nullable|string|max:50',
        ];
    }
}
