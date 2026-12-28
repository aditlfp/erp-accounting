<x-select
    label="Head Office"
    name="head_office_id"
    placeholder="Semua head office"
    :selected="request('head_office_id')"
    :options="$headOfficeOptions ?? []" />

<x-select
    label="Region"
    name="region_id"
    placeholder="Semua region"
    :selected="request('region_id')"
    :options="$regionOptions ?? []" />
