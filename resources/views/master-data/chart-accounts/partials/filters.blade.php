<x-select
    label="Type Account"
    name="type_account_id"
    placeholder="Semua type account"
    :selected="request('type_account_id')"
    :options="$typeAccountOptions ?? []" />
