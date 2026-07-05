<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;

class UpdateStatusRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'status' => 'required|string|in:confirmed,failed',
        ];
    }

    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            if ($this->status === 'failed' && !$this->filled('rejection_reason')) {
                $validator->errors()->add('rejection_reason', 'Alasan penolakan wajib diisi saat status gagal.');
            }

            if ($this->status === 'failed') {
                $this->merge(['rejection_reason' => $this->rejection_reason]);
            }
        });
    }
}
