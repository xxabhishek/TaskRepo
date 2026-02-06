<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;
class StoreSellerRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
   public function authorize(): bool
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
            'name'       => 'required|string|max:255',
            'email'      => 'required|email|unique:sellers,email',
            'mobile_no'  => 'nullable|string|regex:/^[0-9]{10,15}$/|unique:sellers,mobile_no',
            'country'    => 'required|string|max:100',
            'state'      => 'required|string|max:100',
            'skills'     => 'required|array|min:1',
            'skills.*'   => 'string',
          'password'   => [
                'required',
                'confirmed',
                Password::min(8)
                    ->mixedCase()
                    ->numbers()
                    ->symbols(),
            ],
        ];

    }
    public function messages(): array
    {
        return [
            'skills.required'     => 'Please select at least one skill.',
            'skills.*.in'         => 'Invalid skill selected.',
            'mobile_no.regex'     => 'Mobile number must be 10-15 digits.',
            'password.confirmed'  => 'Password confirmation does not match.',
        ];
    }
}
