<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreProductRequest extends FormRequest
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
            'name'        => 'required|string|min:3|max:255',
            'description' => 'nullable|string|max:2000',
            'brands'      => 'required|array|min:1',
            'brands.*.brand_name' => 'required|string|max:100',
            'brands.*.detail'     => 'nullable|string|max:500',
            'brands.*.image'      => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048', // max 2MB
            'brands.*.price'      => 'required|numeric|min:0.01',

        ];

    }
    public function messages(): array
    {
        return [
            'brands.min' => 'Kam se kam ek brand to add karo',
            'brands.*.image.image' => 'Sirf image file allowed hai (jpg, png, webp)',
            'brands.*.price.min' => 'Price zero se zyada hona chahiye',
        ];
    }
}
