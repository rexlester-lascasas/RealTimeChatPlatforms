<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator; // Laravel's Validator interface
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Validation\Rule;
use App\Rules\StrongPassword;

class StoreUserRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

  
    public function rules(): array
    {
        return [


            'name' => [
                'required',
                'string',
                'max:255',
                'min:2'
            ],


              'email' => [
                'required',
                'email:rfc,dns',
                'max:255',
                Rule::unique('users'), // No ignore() for registration
            ],

            'password' => [
                'required',
                'string',
                'min:8',
                'confirmed',
                new StrongPassword() 

            ],



        ];
    }


      public function messages(): array
    {
        return [
            'name.required' => 'The full name is required.',
            'name.min' => 'Name must be at least 2 characters.',
            'email.unique' => 'This email is already registered.',
            // Custom rule message is handled in StrongPassword class
        ];
    }


   public function attributes(): array
    {
        return [
            'name' => 'full name',
            'email' => 'email address',
            'password' => 'password',
        ];
    }

     protected function failedValidation(\Illuminate\Contracts\Validation\Validator $validator)
{
    throw new \Illuminate\Http\Exceptions\HttpResponseException(
        response()->json([
            'success' => false,
            'message' => 'Validation errors occurred.',
            'errors' => $validator->errors(),
        ], 422)
    );
}




     public function validatedData(): array
    {
        $validated = $this->validated();
        
        // Hash password if present
        if (isset($validated['password'])) {
            $validated['password'] = bcrypt($validated['password']);
        }
        
        // Remove password_confirmation (not needed in DB)
        unset($validated['password_confirmation']);
        
        return $validated;
    }
}
