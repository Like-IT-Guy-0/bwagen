<?php

namespace App\Http\Requests;
use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class SectionStoreRequest extends FormRequest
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

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'name' => 'required',
            'stocks' => 'required',
        ];

        if (in_array($this->method(), ['PUT', 'PATCH'])) {
            $user = $this->route()->parameter('id');

            $rules['name'] = [
                'required',
                'string',
                'max:40',
                Rule::unique('users')->ignore($user),
            ];
        }

    }

    public function messages()
    {
        return [
            'name.required' => 'Name is required!',
            'stocks.required' => 'Stocks is required!',
        ];
    }
}
