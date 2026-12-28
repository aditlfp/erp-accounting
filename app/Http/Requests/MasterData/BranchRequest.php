<?php

namespace App\Http\Requests\MasterData;

use Illuminate\Validation\Rule;

class BranchRequest extends MasterDataRequest
{
    public function rules(): array
    {
        $uuid = (string) $this->route('branch');

        return [
            'head_office_id' => ['required', 'string', 'exists:head_offices,uuid'],
            'region_id' => ['required', 'string', 'exists:regions,uuid'],
            'code' => [
                'required',
                'string',
                'max:50',
                Rule::unique('branches', 'code')->ignore($uuid, 'uuid'),
            ],
            'name' => ['required', 'string', 'max:255'],
            'address' => ['nullable', 'string'],
            'phone' => ['nullable', 'string', 'max:50'],
            'email' => ['nullable', 'email', 'max:255'],
            'is_active' => ['required', 'boolean'],
        ];
    }
}
