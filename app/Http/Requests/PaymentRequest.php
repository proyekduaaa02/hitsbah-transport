<?php

namespace App\Http\Requests;

use App\Models\Pembayaran;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PaymentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isUser() ?? false;
    }

    public function rules(): array
    {
        return [
            'metode' => ['required', Rule::in(array_values(array_diff(array_keys(Pembayaran::METODE), ['fintar'])))],
            'midtrans_channel' => ['nullable', 'in:qris,gopay,va_bca,va_bri,va_bni'],
            'bukti_pembayaran' => [
                Rule::requiredIf(fn () => ! in_array($this->input('metode'), ['tunai', 'midtrans'], true)),
                'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072',
            ],
        ];
    }

    public function attributes(): array
    {
        return ['metode' => 'metode pembayaran', 'bukti_pembayaran' => 'bukti pembayaran'];
    }
}
