<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreBookingRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            'beginDate' => 'required|date',
            'endingDate' => 'required|date',
            'user_id' => 'required|integer',
            'car_id' => 'required|integer',
            'status_id' => 'required|integer',
            'path_id' => 'required|integer',
            'beginAgency_id' => 'required|integer',
            'endAgency_id' => 'required|integer',
        ];
    }
}
