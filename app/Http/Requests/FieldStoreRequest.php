<?php

namespace App\Http\Requests;
use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class FieldStoreRequest extends FormRequest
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
            'field' => 'required',
            'value' => 'required',
        ];

        if (in_array($this->method(), ['PUT', 'PATCH'])) {
            $user = $this->route()->parameter('id');

            $rules['field'] = [
                'required',
                'string',
                'max:40',
                Rule::unique('users')->ignore($user),
            ];
            $rules['value'] = [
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
            'field.required' => 'Field is required!',
            'value.required' => 'Value is required!',
        ];
    }
}
