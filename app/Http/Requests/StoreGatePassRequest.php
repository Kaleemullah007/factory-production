<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreGatePassRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'date' => 'required|date',
            'remarks' => 'sometimes|nullable|string',

            'driver_id' => 'sometimes|nullable|integer',
            'driver_name' => 'required_if:driver_id,new|sometimes|nullable|string|max:100',
            'driver_cnic' => 'sometimes|nullable|string|max:20',
            'driver_mobile' => 'sometimes|nullable|string|max:20',

            'vehicle_id' => 'sometimes|nullable|integer',
            'vehicle_no' => 'required_if:vehicle_id,new|sometimes|nullable|string|max:50',
            'vehicle_type' => 'sometimes|nullable|string|max:50',

            'owner_id' => 'required|integer',
        ];
    }

    protected function prepareForValidation()
    {
        $this->merge([
            'owner_id' => auth()->id(),
        ]);
    }
}
