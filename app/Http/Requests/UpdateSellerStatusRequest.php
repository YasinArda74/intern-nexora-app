<?php

namespace App\Http\Requests;

use App\Enums\SellerStatusEnum;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateSellerStatusRequest extends FormRequest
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
            fn (SellerStatusEnum $status): string => $status->value,
            $this->route('seller')->status->allowedTransitions(),
        );

        return [
            'status' => ['required', Rule::in($allowedStatuses)],
            'reason' => [
                Rule::requiredIf(in_array($this->input('status'), [SellerStatusEnum::REJECTED->value, SellerStatusEnum::SUSPENDED->value], true)),
                'nullable',
                'string',
                'max:1000',
            ],
        ];
    }
}
