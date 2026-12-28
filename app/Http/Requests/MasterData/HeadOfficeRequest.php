<?php

namespace App\Http\Requests\MasterData;

use Illuminate\Validation\Rule;

class HeadOfficeRequest extends MasterDataRequest
{
    public function rules(): array
    {
        $uuid = (string) $this->route('head_office');

        return [
            'code' => [
                'required',
                'string',
                'max:50',
                Rule::unique('head_offices', 'code')->ignore($uuid, 'uuid'),
            ],
            'name' => ['required', 'string', 'max:255'],
            'address' => ['nullable', 'string'],
            'city' => ['nullable', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'email' => ['nullable', 'email', 'max:255'],
            'is_active' => ['required', 'boolean'],
        ];
    }
}
