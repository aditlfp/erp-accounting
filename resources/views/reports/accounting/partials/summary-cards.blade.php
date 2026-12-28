@if (in_array($reportKey, ['opening-balance', 'ending-balance'], true))
    <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-3">
        <x-stat-card label="Total Debit" :value="'Rp '.number_format((float) $summary['total_debit'], 2, ',', '.')" :meta="'Period: '.$period['label']" trend="Debit" />
        <x-stat-card label="Total Credit" :value="'Rp '.number_format((float) $summary['total_credit'], 2, ',', '.')" :meta="'Period: '.$period['label']" trend="Credit" />
        <x-stat-card label="Net Balance" :value="'Rp '.number_format((float) $summary['net_balance'], 2, ',', '.')" :meta="'Debit - Credit'" trend="Net" />
    </div>
@elseif ($reportKey === 'general-ledger')
    <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
        <x-stat-card label="Opening Balance" :value="'Rp '.number_format((float) $summary['opening_balance'], 2, ',', '.')" :meta="'Before period'" trend="Opening" />
        <x-stat-card label="Total Debit" :value="'Rp '.number_format((float) $summary['total_debit'], 2, ',', '.')" :meta="'Period movement'" trend="Debit" />
        <x-stat-card label="Total Credit" :value="'Rp '.number_format((float) $summary['total_credit'], 2, ',', '.')" :meta="'Period movement'" trend="Credit" />
        <x-stat-card label="Ending Balance" :value="'Rp '.number_format((float) $summary['ending_balance'], 2, ',', '.')" :meta="'Running balance'" trend="Ending" />
    </div>
@elseif (isset($summary['opening_cash']))
    <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-5">
        <x-stat-card label="Opening Cash" :value="'Rp '.number_format((float) $summary['opening_cash'], 2, ',', '.')" :meta="'Before period'" trend="Opening" />
        <x-stat-card label="Total Inflow" :value="'Rp '.number_format((float) $summary['total_inflow'], 2, ',', '.')" :meta="'Cash in'" trend="Inflow" />
        <x-stat-card label="Total Outflow" :value="'Rp '.number_format((float) $summary['total_outflow'], 2, ',', '.')" :meta="'Cash out'" trend="Outflow" />
        <x-stat-card label="Net Cash Flow" :value="'Rp '.number_format((float) $summary['net_cash_flow'], 2, ',', '.')" :meta="'Inflow - Outflow'" trend="Net" />
        <x-stat-card label="Ending Cash" :value="'Rp '.number_format((float) $summary['ending_cash'], 2, ',', '.')" :meta="'Closing cash'" trend="Ending" />
    </div>
@elseif (isset($summary['total_pendapatan']))
    <div class="grid gap-4 md:grid-cols-3">
        <x-stat-card label="Total Pendapatan" :value="'Rp '.number_format((float) $summary['total_pendapatan'], 2, ',', '.')" :meta="'Revenue'" trend="Pendapatan" />
        <x-stat-card label="Total Biaya" :value="'Rp '.number_format((float) $summary['total_biaya'], 2, ',', '.')" :meta="'Expense'" trend="Biaya" />
        <x-stat-card label="Laba Rugi" :value="'Rp '.number_format((float) $summary['laba_rugi'], 2, ',', '.')" :meta="'Pendapatan - Biaya'" trend="Result" />
    </div>
@elseif (isset($summary['aktiva']))
    <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
        <x-stat-card label="Aktiva" :value="'Rp '.number_format((float) $summary['aktiva'], 2, ',', '.')" :meta="'Assets'" trend="Aktiva" />
        <x-stat-card label="Hutang" :value="'Rp '.number_format((float) $summary['hutang'], 2, ',', '.')" :meta="'Liabilities'" trend="Hutang" />
        <x-stat-card label="Modal" :value="'Rp '.number_format((float) $summary['modal'], 2, ',', '.')" :meta="'Equity'" trend="Modal" />
        <x-stat-card label="Selisih" :value="'Rp '.number_format((float) $summary['selisih'], 2, ',', '.')" :meta="'Aktiva - (Hutang+Modal)'" trend="Check" />
    </div>
@endif
