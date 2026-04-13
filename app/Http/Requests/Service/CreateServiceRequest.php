<?php

namespace App\Http\Requests\Service;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class CreateServiceRequest extends FormRequest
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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'service'=>['required'],
            'service.*.language_id'=>['required','int'], //ulduzun yerine index,1,0,2,3 de yaza bilerik
            'service.*.title'=>['required']
        ];
    }
    public function attributes()
    {
        return [
          'service'=>'Xidmət',
          'service.*.language_id'=>'Dil',
          'service.*.title'=>'Başlıq'
        ];
    }

    public function messages()
    {
        return[
           'service.required'=>':attribute boş olmamalıdır!',
           'service.*.language_id.required'=>':attribute vacibdir',
           'service.*.languauge_id.int'=>':attribute uyğun deyil',
           'service.*.title.required'=>':attribute boş olmamalıdır'
        ];
    }

    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(
            response()->json([
              'success'=>false,
              'message'=>'Ugursuz',
              'errors'=>$validator->errors()
            ], 422)
        );
    }
}
