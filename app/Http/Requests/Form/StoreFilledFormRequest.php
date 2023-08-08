<?php

namespace App\Http\Requests\Form;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class StoreFilledFormRequest extends FormRequest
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
     * @return array<string, mixed>
     */
    public function rules()
    {
        return [
            'fill_date' => 'required|date|date_format:Y-m-d',
            'form_id' => 'required|exists:forms,id',
            'fields' => 'required|array',
            'fields.*.form_field_id' => 'required|exists:form_fields,id',
            'fields.*.selected_option_id' => 'nullable|exists:options,id',
            'fields.*.is_checked' => 'nullable|in:1,0',
            'fields.*.text_value' => 'nullable|string',
            'fields.*.numeric_value' => 'nullable|string',
            'fields.*.date_time_value' => 'nullable|string',
        ];
    }

    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(
            response()->json([
                'success' => false,
                'message' => $validator->errors()->first(),
            ], 422)
        );
    }
}
