<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class TagRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $nameRules = [
            'required',
            'string',
            'max:100',
            'regex:/[\pL\pN]/u',
        ];

        $tag = $this->route('tag');

        foreach (['en', 'tr'] as $locale) {
            $uniqueRule = Rule::unique('tags', 'name->' . $locale);

            if ($tag !== null) {
                $uniqueRule->ignore($tag->getKey());
            }

            $nameRules[] = $uniqueRule;
        }

        return [
            'name' => $nameRules,
        ];
    }

    public function messages(): array
    {
        return [
            'name.regex' => trans('The label name must contain at least one letter or number.'),
            'name.unique' => trans('This tag name is already in use.'),
        ];
    }
}
