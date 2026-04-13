<?php

namespace App\Http\Requests\Customer;

use App\Traits\CustomerRequestAttributes;
use App\Traits\CustomerRequestMessages;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Contracts\Validation\Validator;

class UpdateCustomerRequest extends FormRequest
{
    use CustomerRequestAttributes,CustomerRequestMessages;
    
    private string $destination = 'update';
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
          'first_name'=>['nullable','min:3','max:12'],
          'last_name'=>['nullable','min:3','max:16'],
          'email'=>['nullable','email'],
          'phone'=>['nullable'],
          'registrated_at'=>['nullable','date']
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
