<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProductRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        $id = $this->route('id') ?? $this->route('product') ?? null;

        $uniqueName = 'unique:products,name';
        if ($id) {
            $uniqueName = 'unique:products,name,'.$id;
        }

        return [
            'name' => ['required', $uniqueName],
            'category_id' => 'required|integer',
            'price' => 'required|numeric',
            'description' => 'required|string',
            'stock' => 'nullable|integer',
        ];
    }
}
