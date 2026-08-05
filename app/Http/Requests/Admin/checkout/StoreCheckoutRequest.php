<?php

namespace App\Http\Requests\Admin\checkout;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class StoreCheckoutRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        $validation = [
            'first_name'     => Auth::check() ? 'nullable|string|max:255' : 'required|string|max:255',
            'last_name'      => Auth::check() ? 'nullable|string|max:255' : 'required|string|max:255',
            'email'          => Auth::check() ? 'nullable|email' : 'required|email',
            'phone'          => 'nullable|string|max:20',
            'street_address' => 'required|string|max:255',
            'postal_code'    => 'required|string|max:20',
            'city'           => 'required|string|max:100',
            'state'          => 'required|string|max:100',
            'country'        => 'required|string|max:100',
            'stripeToken'    => 'required|string',
        ];

        return $validation;
    }

    public function attributes() {
        return [
            'first_name'     => 'Nombre',
            'last_name'      => 'Apellidos',
            'email'          => 'Correo electrónico',
            'phone'          => 'Teléfono',
            'street_address' => 'Dirección de la calle',
            'postal_code'    => 'Código postal',
            'city'           => 'Ciudad',
            'country'        => 'País',
        ];
    }
}
