<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CategoryRequest extends FormRequest
{
    public function rules(): array
    {
        $isUpdate = $this->route('category') !== null;

        return [
            'name' => [
                'required',
                'string',
                'max:20',
            ],
            'bn_name' => [
                'required',
                'string',
            ],
            'alias' => [
                'string',
                'max:20',
                $isUpdate ? 'unique:categories,alias,' . $this->route('category')->id : 'unique:categories,alias',
            ],
            'status' => [
                'required',
                'integer',
            ],
        ];
    }
}
