<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CheckoutRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isUser() ?? false;
    }

    public function rules(): array
    {
        return [
            'services' => ['nullable', 'array'],
            'services.*' => ['integer', 'distinct', 'exists:installation_services,id_services'],
            'tanggal' => ['nullable', 'required_with:services', 'date_format:Y-m-d', 'after_or_equal:today', 'before_or_equal:'.now()->addDays(60)->toDateString()],
            'jam' => ['nullable', 'required_with:services', 'date_format:H:i'],
            'metode_pembayaran' => ['nullable', 'in:manual,midtrans'],
            'midtrans_channel' => ['nullable', 'in:qris,gopay,va_bca,va_bri,va_bni'],
        ];
    }

    public function attributes(): array
    {
        return ['services' => 'jasa pemasangan', 'tanggal' => 'tanggal pemasangan', 'jam' => 'jam pemasangan'];
    }
}
