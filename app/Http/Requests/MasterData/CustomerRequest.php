<?php

namespace App\Http\Requests\MasterData;

use Illuminate\Validation\Rule;

class CustomerRequest extends MasterDataRequest
{
    public function rules(): array
    {
        $uuid = (string) $this->route('customer');

        return [
            'code' => [
                'required',
                'string',
                'max:50',
                Rule::unique('customers', 'code')->ignore($uuid, 'uuid'),
            ],
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'email' => ['nullable', 'email', 'max:255'],
            'address' => ['nullable', 'string'],
            'is_active' => ['required', 'boolean'],
        ];
    }
}
