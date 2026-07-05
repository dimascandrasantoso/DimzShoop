<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;

class StoreOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'payment_method' => 'required|string',
        ];
    }

    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            if ($this->routeIs('api.joki.orders.store')) {
                $validator->addRules([
                    'moonton_email' => 'required|email',
                    'moonton_password' => 'required|string',
                    'from_rank' => 'required|string',
                    'from_star' => 'required|integer|min:0',
                    'to_rank' => 'required|string',
                    'to_star' => 'required|integer|min:0',
                ]);
            }

            if ($this->routeIs('api.topup.orders.store')) {
                $validator->addRules([
                    'user_id_game' => 'required|string',
                    'zone_id_game' => 'required|string',
                    'items' => 'required|array|min:1',
                    'items.*.product_id' => 'required|integer|exists:topup_products,id',
                    'items.*.quantity' => 'required|integer|min:1',
                ]);
            }
        });
    }
}
