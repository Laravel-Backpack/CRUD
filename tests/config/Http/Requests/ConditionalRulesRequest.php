<?php

namespace Backpack\CRUD\Tests\Config\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ConditionalRulesRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'name' => Rule::when(true, ['required', 'min:3']),
        ];
    }
}
