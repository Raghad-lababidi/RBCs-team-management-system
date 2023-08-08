<?php

namespace App\Http\Requests\Form;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class StoreFormRequest extends FormRequest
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
            'name' => 'required|string',
            'description' => 'nullable|string',
            'is_template' => 'nullable|in:0,1',
            'form_type_id' => 'required|exists:form_types,id',
            'expired_date' => 'nullable|date|date_format:Y-m-d',
            'form_groups' => 'required|array',
            'form_groups.*.name' => 'required|string',
            'form_groups.*.description' => 'nullable|string',
            'form_groups.*.index' => 'required|integer',
            'form_groups.*.form_fields' => 'required|array',
            'form_groups.*.form_fields.*.name' => 'required|string',
            'form_groups.*.form_fields.*.index' => 'required|integer',
            'form_groups.*.form_fields.*.is_optional' => 'nullable|in:0,1',
            'form_groups.*.form_fields.*.field_type_id' => 'required|exists:field_types,id',
            'form_groups.*.form_fields.*.options' => 'required_if:form_groups.*.form_fields.*.field_type_id,in:3,4,8|array',
            'form_groups.*.form_fields.*.options.*.name' => 'required_with:form_groups.*.form_fields.*.options|string',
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
