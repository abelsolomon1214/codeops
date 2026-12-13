<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateDishRequest extends FormRequest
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
        if ($this->has('name')&& is_string($this->name)){
            $this->merge(['name'=>$this->string('name')->trim()->toString(),]);
        }
        
        if ($this->has('area')&& is_string($this->area)){
            $this->merge(['area'=>$this->string('area')->trim()->toString(),]);
        }
        if ($this->has('price')&& is_string($this->price) && preg_match('/^-?\d+$/', trim($this->price))){
            $this->merge(['price'=>(int) trim($this->price),]);
        }
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, Rule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'restaurant_id'=> ['sometimes', 'nullable', 'integer', 'exists:restaurants,id'],
            'name'=> ['sometimes','bail', 'required', 'string', 'max:120'],
            'price'=> ['sometimes','bail', 'required', 'integer', 'min:100', 'max:1000000'],
            'is_fasting' => ['sometimes', 'bail','required', 'boolean'],
            'area'=> ['sometimes', 'bail','required', 'string', Rule::in(config('addiseats.zones', []))],
        ];
    }
    public function messages(): array
    {
        return [
            'price.min' => 'The price must be a positive amount of at least 100 santim (1.00 ETB).',
            'area.in'   => 'Addis Eats does not deliver to that area yet.',
        ];
    }
}
