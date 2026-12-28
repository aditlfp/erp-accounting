<?php

namespace App\Http\Requests\MasterData;

use Illuminate\Validation\Rule;

class TypeAccountRequest extends MasterDataRequest
{
    public function rules(): array
    {
        $uuid = (string) $this->route('type_account');

        return [
            'code' => [
                'required',
                'string',
                'max:50',
                Rule::unique('type_accounts', 'code')->ignore($uuid, 'uuid'),
            ],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'is_active' => ['required', 'boolean'],
        ];
    }
}
