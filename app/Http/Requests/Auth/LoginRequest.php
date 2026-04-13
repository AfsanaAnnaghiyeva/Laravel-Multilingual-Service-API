<?php

namespace App\Http\Requests\Auth;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Contracts\Validation\Validator;

class LoginRequest extends FormRequest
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
            'email'=>['required','email'],
            'password'=>['required','min:3']
        ];
    }
    public function attributes(): array
    {
        return [
            'email'=>'E-poct unvani',
            'password'=>'Sifre'
        ];
    }
    public function messages(): array
    {
      return [
        'email.required'=>':attribute boş olmamalıdır',
        'email.email'=>'Qeyd olunan :attribute dəyəri e-poçt standartına uyğun gəlmir',
        'password.required'=>':attribute boş olmamalıdır',
        'password.min'=>':attribute minumum 3 simvol olmalıdır'
      ];
    }
     protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(
            response()->json([
              'status'=>'Xəta',
              'message'=>'Uyğun olmayan məlumat',
              'errors'=>$validator->errors()
            ],422)
        );
    }
}
