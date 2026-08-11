<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StockRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'country' => 'required|max:255',
            'category' => 'required|max:255',
            'make_id' => 'nullable|uuid',
            'model_id' => 'nullable|uuid',
            'package_id' => 'nullable|uuid',
            'color' => 'required|string|max:255',
            'fuel' => 'required|string|max:255',
            'registration_month' => 'nullable|string|max:255',
            'registration_year' => 'nullable|integer|min:1900',
            'manufacture_month' => 'nullable|string|max:255',
            'manufacture_year' => 'nullable|integer|min:1900',
            'steering' => 'required|string|max:255',
            'transmission' => 'required|string|max:255',
            'drive' => 'required|string|max:255',
            // 'chassis_number' => 'required|string|max:255|unique:stocks,chassis_number,'. $this->id,
            'chassis_number' => 'required|string|max:255',
            'engine_stock' => 'nullable|string|max:255',
            'price' => 'required|numeric|min:0|max:9999999999.99',
            'mileage' => 'nullable|integer|min:0',
            'weight' => 'nullable|numeric|min:0|max:999999.99',
            'seats' => 'nullable|integer|min:1|max:50',
            'doors' => 'nullable|integer|min:1|max:10',
            'stock_action' => 'nullable|string|max:255',
            // 'title_image' => 'required',
            'body' => 'nullable|string|max:100',
            'standard_features' => 'required'
        ];
    }

    public function messages()
    {
        return [
            // 'chassis_number.unique' => 'The chassis number must be unique.',
            'price.min' => 'Price cannot be negative.',
            'seats.min' => 'A vehicle must have at least one seat.',
            'doors.min' => 'A vehicle must have at least one door.',
            'registration_year.max' => 'Registration year cannot be in the future.',
            'manufacture_year.max' => 'Manufacture year cannot be in the future.'
        ];
    }
}
