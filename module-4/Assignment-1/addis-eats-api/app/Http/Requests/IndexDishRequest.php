<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class IndexDishRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }
    protected function prepareForValidation(): void
    {
        if ($this->has('area')&& is_string($this->area)){
            $this->merge(['area'=>$this->string('area')->trim()->toString(),]);
        }
        if ($this->has('sort')&& is_string($this->sort)){
            $this->merge(['sort'=>$this->string('sort')->trim()->toString(),]);
        }
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'area'=>      ['sometimes', 'nullable', 'string', ],
            'max_price'=> ['sometimes','nullable', 'integer', 'min:10', 'max:1000000'],
            'fasting'=>   ['sometimes','nullable', 'boolean'],
            'sort' =>     ['sometimes', 'nullable','string', Rule::in(['name', '-name', 'price', '-price', 'created_at', '-created_at'])],
            'per_page' => ['sometimes', 'nullable','integer', 'min:1', 'max:100'],
        ];
    
    }
    public function filters(): array
    {
        $validated = $this->validated();

        return [
            'area'      => $validated['area'] ?? null,
            'max_price' => isset($validated['max_price']) ? (int) $validated['max_price'] : null,
            'fasting'   => array_key_exists('fasting', $validated) && $validated['fasting'] !== null
                ? filter_var($validated['fasting'], FILTER_VALIDATE_BOOLEAN)
                : null,
            'sort'      => $validated['sort'] ?? 'price',
            'per_page'  => isset($validated['per_page']) ? (int) $validated['per_page'] : 15,
        ];
    }
}

