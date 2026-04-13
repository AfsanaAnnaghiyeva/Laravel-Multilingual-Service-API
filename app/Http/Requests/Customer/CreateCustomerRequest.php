<?php

namespace App\Http\Requests\Customer;

use App\Traits\CustomerRequestAttributes;
use App\Traits\CustomerRequestMessages;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class CreateCustomerRequest extends FormRequest
{
    use CustomerRequestAttributes,CustomerRequestMessages;

    private string $destination = 'create';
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
          'first_name'=>['required','min:3','max:12'],
          'last_name'=>['required','min:3','max:16'],
          'email'=>['required','email'],
          'phone'=>['required'],
          'registrated_at'=>['required','date']
        ];
    }

     protected function failedValidation(Validator $validator)
     {
        throw new HttpResponseException(
            response()->json([
                'success'=>false,
                'message'=>'Xəta',
                'errors'=> $validator->errors()
            ],422)
        );
     }
}
