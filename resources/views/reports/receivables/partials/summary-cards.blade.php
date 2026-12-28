<div class="grid gap-4 md:grid-cols-2 xl:grid-cols-5">
    <x-stat-card
        label="Total Outstanding"
        :value="'Rp '.number_format((float) $summary['total_outstanding'], 2, ',', '.')"
        :meta="'As of '.$asOfDate->format('d M Y')"
        trend="Outstanding" />

    <x-stat-card
        label="0-30 Days"
        :value="'Rp '.number_format((float) $summary['0_30'], 2, ',', '.')"
        :meta="'Current to 30 days'"
        trend="Bucket" />

    <x-stat-card
        label="31-60 Days"
        :value="'Rp '.number_format((float) $summary['31_60'], 2, ',', '.')"
        :meta="'Middle aging bucket'"
        trend="Bucket" />

    <x-stat-card
        label="61-90 Days"
        :value="'Rp '.number_format((float) $summary['61_90'], 2, ',', '.')"
        :meta="'Late aging bucket'"
        trend="Bucket" />

    <x-stat-card
        label="> 90 Days"
        :value="'Rp '.number_format((float) $summary['90_plus'], 2, ',', '.')"
        :meta="'Critical overdue'"
        trend="Bucket" />
</div>
