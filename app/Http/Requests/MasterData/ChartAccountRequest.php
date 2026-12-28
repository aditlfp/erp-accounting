<?php

namespace App\Http\Requests\MasterData;

use Illuminate\Validation\Rule;

class ChartAccountRequest extends MasterDataRequest
{
    public function rules(): array
    {
        $uuid = (string) $this->route('chart_account');

        return [
            'kd_account' => [
                'required',
                'string',
                'max:50',
                Rule::unique('chart_accounts', 'kd_account')->ignore($uuid, 'uuid'),
            ],
            'nm_account' => ['required', 'string', 'max:255'],
            'type_account_id' => ['required', 'string', 'exists:type_accounts,uuid'],
            'currency' => ['required', 'string', 'max:10'],
            'saldo_normal' => ['required', 'string', Rule::in(['debit', 'kredit'])],
            'level' => ['required', 'integer', 'min:1', 'max:9'],
            'keterangan' => ['nullable', 'string'],
            'is_active' => ['required', 'boolean'],
        ];
    }
}
