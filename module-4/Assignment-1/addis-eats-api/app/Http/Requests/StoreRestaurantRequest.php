<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreRestaurantRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }
    protected function prepartionForValidation(): void
    {
        if ($this->has('name')&& is_string($this->name)){
            $this->merge(['name'=>$this->string('name')->trim()->toString(),]);
        }
        if ($this->has('slug')&& is_string($this->slug)){
            $this->merge(['slug'=>$this->string('slug')->trim()->lower()->toString(),]);
        }
        if ($this->has('area')&& is_string($this->area)){
            $this->merge(['area'=>$this->string('area')->trim()->toString(),]);
        }
        if ($this->has('phone')&& is_string($this->phone)){
            $this->merge(['phone'=>$this->string('phone')->trim()->toString(),]);
        }
        if ($this->has('opening_hours')&& is_string($this->opening_hours)){
            $this->merge(['opening_hours'=>$this->string('opening_hours')->trim()->toString(),]);
        }
        
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, VlidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name'=>['bail','required','string','max:120'],
            'slug'=>['bail','required','string','alpha_dash', 'max:140', Rule::unique('restaurants', 'slug')],
            'area'=>['bail','required','string',Rule::in(config('addiseats.zones', []))],
            'phone'=> ['bail', 'required', 'string', 'max:25'],
            'opening_hours'=> ['bail', 'required', 'string', 'max:60'],    
        ];
    }
}
