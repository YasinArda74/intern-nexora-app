<?php

namespace App\Http\Requests;

use App\Enums\OrderStatusEnum;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateOrderStatusRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        $allowedStatuses = array_map(
            fn (OrderStatusEnum $status): string => $status->value,
            $this->route('order')->status->manualTransitions(),
        );

        return [
            'status' => ['required', Rule::in($allowedStatuses)],
            'reason' => [
                Rule::requiredIf($this->input('status') === OrderStatusEnum::CANCELLED->value),
                'nullable',
                'string',
                'max:1000',
            ],
        ];
    }
}
