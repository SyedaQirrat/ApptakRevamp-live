<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class VendorOrderRequest extends FormRequest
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
            'email'        => ['required'],
            'products'              => ['array', 'required'],
            'products.*.id'         => ['required'],
            'products.*.variant'    => ['required'],
            'products.*.quantity'   => ['required'],
            'shipping_data'         => ['array', 'required'],
            'payment_option'        => ['required'],
        ];
    }
}
