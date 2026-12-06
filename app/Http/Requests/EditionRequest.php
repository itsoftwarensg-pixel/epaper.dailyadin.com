<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class EditionRequest extends FormRequest
{
    public function rules(): array
    {
        $isUpdate = $this->route('edition') !== null;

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
                $isUpdate ? 'unique:editions,alias,' . $this->route('edition')->id : 'unique:editions,alias',
            ],
            'status' => [
                'required',
                'integer',
            ],
        ];
    }
}
