<?php

namespace App\Http\Requests\MasterData;

use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class UserRequest extends MasterDataRequest
{
    public function rules(): array
    {
        $uuid = (string) $this->route('user');
        $passwordRules = $this->isMethod('post') ? ['required'] : ['nullable'];

        return [
            'name' => ['required', 'string', 'max:255'],
            'username' => [
                'required',
                'string',
                'max:255',
                Rule::unique('users', 'username')->ignore($uuid, 'uuid'),
            ],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($uuid, 'uuid'),
            ],
            'password' => [...$passwordRules, 'confirmed', Password::defaults()],
            'is_active' => ['required', 'boolean'],
        ];
    }
}
