<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $data = [
            'id' => $this->id,
            'invoice_id' => $this->invoice_id,
            'type' => $this->type ?? null,
            'total_price' => $this->total_price,
            'payment_method' => $this->payment_method,
            'status' => $this->status,
            'payment_proof' => $this->payment_proof ? url('/simg/' . $this->payment_proof) : null,
            'confirmed_at' => $this->confirmed_at,
            'rejection_reason' => $this->rejection_reason,
            'created_at' => $this->created_at,
        ];

        if ($this->type === 'joki' || $this->table === 'joki_orders') {
            $data['moonton_email'] = $this->moonton_email;
            $data['from_rank'] = $this->from_rank;
            $data['from_tier'] = $this->from_tier;
            $data['from_star'] = $this->from_star;
            $data['to_rank'] = $this->to_rank;
            $data['to_tier'] = $this->to_tier;
            $data['to_star'] = $this->to_star;
        }

        if ($this->type === 'topup' || $this->table === 'topup_orders') {
            $data['user_id_game'] = $this->user_id_game;
            $data['zone_id_game'] = $this->zone_id_game;
        }

        return $data;
    }
}
