<?php

namespace App\Http\Requests\Offer;

use Illuminate\Foundation\Http\FormRequest;

class UpdateOfferRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'price' => ['nullable','min:1','numeric'],
            'new_price' => ['nullable','min:1','numeric'],
            'name_en' => ['nullable'],
            'name_ar' => ['nullable'],
            'description_en' =>  ['nullable','string','max:1200'],
            'description_ar' =>  ['nullable','string','max:1200'],
            'image' => ['nullable'],
        ];
    }
}
