<?php

namespace App\Http\Requests\Order;

use Illuminate\Foundation\Http\FormRequest;

class PlaceOrderRequest extends FormRequest
{

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'payment_method' => ['required', 'string', 'in:bank_transfer,cash_on_delivery,upi'],
            'bank_name' => ['required_if:payment_method,bank_transfer', 'string', 'max:255'],
            'account_holder_name' => ['required_if:payment_method,bank_transfer', 'string', 'max:255'],
            'account_number' => ['required_if:payment_method,bank_transfer', 'string', 'max:50'],
            'ifsc_code' => ['required_if:payment_method,bank_transfer', 'string', 'max:11'],
            'transaction_reference' => ['nullable', 'string', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'payment_method.required' => 'Payment method is required.',
            'payment_method.in' => 'Payment method must be bank_transfer, cash_on_delivery, or upi.',
            'bank_name.required_if' => 'Bank name is required for bank transfer.',
            'account_holder_name.required_if' => 'Account holder name is required for bank transfer.',
            'account_number.required_if' => 'Account number is required for bank transfer.',
            'ifsc_code.required_if' => 'IFSC code is required for bank transfer.',
        ];
    }
}