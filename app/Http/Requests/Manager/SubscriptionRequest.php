<?php

namespace App\Http\Requests\Manager;

use Illuminate\Foundation\Http\FormRequest;

class SubscriptionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->role === 'manager';
    }

    public function rules(): array
    {
        // customer_id مطلوب فقط من مسار /subscriptions (ليس من /customers/{customer}/subscriptions)
        $customerRequired = $this->routeIs('manager.subscriptions.store')
            ? 'required|exists:customers,id'
            : 'nullable|exists:customers,id';

        return [
            'customer_id'     => $customerRequired,
            'service_name'    => 'required|string|max:150',
            'service_type'    => 'nullable|string|max:50',
            'description'     => 'nullable|string|max:2000',
            'start_date'      => 'required|date',
            'end_date'        => 'nullable|date|after:start_date',
            'duration_months' => 'nullable|integer|min:1|max:120',
            'status'          => 'required|in:active,pending,expired,cancelled',
            'price'           => 'required|numeric|min:0',
            'auto_renew'      => 'boolean',
            'renewal_date'    => 'nullable|date',
            'notes'           => 'nullable|string|max:2000',
        ];
    }

    public function messages(): array
    {
        return [
            'customer_id.required'  => 'يجب اختيار العميل.',
            'customer_id.exists'    => 'العميل المحدد غير موجود.',
            'service_name.required' => 'اسم الخدمة مطلوب.',
            'start_date.required'   => 'تاريخ البدء مطلوب.',
            'end_date.after'        => 'تاريخ الانتهاء يجب أن يكون بعد تاريخ البدء.',
            'price.required'        => 'السعر مطلوب.',
            'price.numeric'         => 'السعر يجب أن يكون رقماً.',
            'status.in'             => 'الحالة غير صحيحة.',
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'auto_renew' => $this->boolean('auto_renew'),
        ]);

        // احسب end_date من duration_months إذا لم يُعطَ
        if (! $this->end_date && $this->duration_months && $this->start_date) {
            $this->merge([
                'end_date' => \Carbon\Carbon::parse($this->start_date)
                    ->addMonths((int) $this->duration_months)
                    ->toDateString(),
            ]);
        }
    }
}
