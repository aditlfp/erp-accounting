<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <style>
            body { font-family: DejaVu Sans, sans-serif; color: #0f172a; font-size: 11px; }
            .header { border-bottom: 1px solid #cbd5e1; padding-bottom: 12px; margin-bottom: 16px; }
            .title { font-size: 22px; font-weight: 700; margin: 0; }
            .muted { color: #64748b; font-size: 11px; }
            table { width: 100%; border-collapse: collapse; margin-top: 12px; }
            th, td { border: 1px solid #cbd5e1; padding: 8px; text-align: left; }
            th { background: #f8fafc; font-size: 10px; text-transform: uppercase; color: #475569; }
            .right { text-align: right; }
            .summary { margin-top: 14px; }
            .summary td { border: none; padding: 3px 0; }
        </style>
    </head>
    <body>
        <div class="header">
            <div class="title">{{ $title }}</div>
            <div class="muted">{{ $description }}</div>
            <div class="muted">Period: {{ $period['label'] }}</div>
        </div>

        @if (in_array($reportKey, ['opening-balance', 'ending-balance'], true))
            <table class="summary">
                <tr><td>Total Debit</td><td class="right">Rp {{ number_format((float) $summary['total_debit'], 2, ',', '.') }}</td></tr>
                <tr><td>Total Credit</td><td class="right">Rp {{ number_format((float) $summary['total_credit'], 2, ',', '.') }}</td></tr>
                <tr><td>Net Balance</td><td class="right">Rp {{ number_format((float) $summary['net_balance'], 2, ',', '.') }}</td></tr>
            </table>
        @elseif ($reportKey === 'general-ledger')
            <table class="summary">
                <tr><td>Opening Balance</td><td class="right">Rp {{ number_format((float) $summary['opening_balance'], 2, ',', '.') }}</td></tr>
                <tr><td>Total Debit</td><td class="right">Rp {{ number_format((float) $summary['total_debit'], 2, ',', '.') }}</td></tr>
                <tr><td>Total Credit</td><td class="right">Rp {{ number_format((float) $summary['total_credit'], 2, ',', '.') }}</td></tr>
                <tr><td>Ending Balance</td><td class="right">Rp {{ number_format((float) $summary['ending_balance'], 2, ',', '.') }}</td></tr>
            </table>
        @elseif (isset($summary['opening_cash']))
            <table class="summary">
                <tr><td>Opening Cash</td><td class="right">Rp {{ number_format((float) $summary['opening_cash'], 2, ',', '.') }}</td></tr>
                <tr><td>Total Inflow</td><td class="right">Rp {{ number_format((float) $summary['total_inflow'], 2, ',', '.') }}</td></tr>
                <tr><td>Total Outflow</td><td class="right">Rp {{ number_format((float) $summary['total_outflow'], 2, ',', '.') }}</td></tr>
                <tr><td>Net Cash Flow</td><td class="right">Rp {{ number_format((float) $summary['net_cash_flow'], 2, ',', '.') }}</td></tr>
                <tr><td>Ending Cash</td><td class="right">Rp {{ number_format((float) $summary['ending_cash'], 2, ',', '.') }}</td></tr>
            </table>
        @elseif (isset($summary['total_pendapatan']))
            <table class="summary">
                <tr><td>Total Pendapatan</td><td class="right">Rp {{ number_format((float) $summary['total_pendapatan'], 2, ',', '.') }}</td></tr>
                <tr><td>Total Biaya</td><td class="right">Rp {{ number_format((float) $summary['total_biaya'], 2, ',', '.') }}</td></tr>
                <tr><td>Laba Rugi</td><td class="right">Rp {{ number_format((float) $summary['laba_rugi'], 2, ',', '.') }}</td></tr>
            </table>
        @elseif (isset($summary['aktiva']))
            <table class="summary">
                <tr><td>Aktiva</td><td class="right">Rp {{ number_format((float) $summary['aktiva'], 2, ',', '.') }}</td></tr>
                <tr><td>Hutang</td><td class="right">Rp {{ number_format((float) $summary['hutang'], 2, ',', '.') }}</td></tr>
                <tr><td>Modal</td><td class="right">Rp {{ number_format((float) $summary['modal'], 2, ',', '.') }}</td></tr>
                <tr><td>Selisih</td><td class="right">Rp {{ number_format((float) $summary['selisih'], 2, ',', '.') }}</td></tr>
            </table>
        @endif

        @if (!empty($formula))
            <p><strong>Formula:</strong> {{ $formula }}</p>
        @endif

        @if (in_array($reportKey, ['opening-balance', 'ending-balance'], true))
            <table>
                <thead><tr><th>Account Code</th><th>Account Name</th><th>Type</th><th>Debit</th><th>Credit</th><th>Net Balance</th></tr></thead>
                <tbody>
                    @foreach ($rows as $row)
                        <tr>
                            <td>{{ $row['kd_account'] }}</td><td>{{ $row['nm_account'] }}</td><td>{{ $row['type_code'] }}</td>
                            <td class="right">Rp {{ number_format((float) $row['debit'], 2, ',', '.') }}</td>
                            <td class="right">Rp {{ number_format((float) $row['credit'], 2, ',', '.') }}</td>
                            <td class="right">Rp {{ number_format((float) $row['balance'], 2, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @elseif ($reportKey === 'general-ledger')
            <table>
                <thead><tr><th>Date</th><th>Transaction No</th><th>Description</th><th>Debit</th><th>Credit</th><th>Running Balance</th></tr></thead>
                <tbody>
                    @foreach ($rows as $row)
                        <tr>
                            <td>{{ \Carbon\Carbon::parse($row['date'])->format('d M Y') }}</td>
                            <td>{{ $row['transaction_no'] }}</td>
                            <td>{{ $row['description'] ?: '-' }}</td>
                            <td class="right">Rp {{ number_format((float) $row['debit'], 2, ',', '.') }}</td>
                            <td class="right">Rp {{ number_format((float) $row['credit'], 2, ',', '.') }}</td>
                            <td class="right">Rp {{ number_format((float) $row['running_balance'], 2, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @elseif ($reportKey === 'cash-flow')
            <table>
                <thead><tr><th>Transaction Type</th><th>Inflow</th><th>Outflow</th><th>Net</th></tr></thead>
                <tbody>
                    @foreach ($rows as $row)
                        <tr>
                            <td>{{ $row['transaction_type'] }}</td>
                            <td class="right">Rp {{ number_format((float) $row['inflow'], 2, ',', '.') }}</td>
                            <td class="right">Rp {{ number_format((float) $row['outflow'], 2, ',', '.') }}</td>
                            <td class="right">Rp {{ number_format((float) $row['net'], 2, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @elseif ($reportKey === 'profit-and-loss')
            <table>
                <thead><tr><th>Category</th><th>Account Code</th><th>Account Name</th><th>Amount</th></tr></thead>
                <tbody>
                    @foreach ($rows['revenues'] as $row)
                        <tr><td>Revenue</td><td>{{ $row['kd_account'] }}</td><td>{{ $row['nm_account'] }}</td><td class="right">Rp {{ number_format((float) $row['amount'], 2, ',', '.') }}</td></tr>
                    @endforeach
                    @foreach ($rows['expenses'] as $row)
                        <tr><td>Expense</td><td>{{ $row['kd_account'] }}</td><td>{{ $row['nm_account'] }}</td><td class="right">Rp {{ number_format((float) $row['amount'], 2, ',', '.') }}</td></tr>
                    @endforeach
                </tbody>
            </table>
        @elseif ($reportKey === 'consolidated-balance-sheet')
            <table>
                <thead><tr><th>Branch</th><th>Aktiva</th><th>Hutang</th><th>Modal</th><th>Selisih</th></tr></thead>
                <tbody>
                    @foreach ($rows as $row)
                        <tr>
                            <td>{{ $row['branch_name'] }}</td>
                            <td class="right">Rp {{ number_format((float) $row['aktiva'], 2, ',', '.') }}</td>
                            <td class="right">Rp {{ number_format((float) $row['hutang'], 2, ',', '.') }}</td>
                            <td class="right">Rp {{ number_format((float) $row['modal'], 2, ',', '.') }}</td>
                            <td class="right">Rp {{ number_format((float) $row['selisih'], 2, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @elseif ($reportKey === 'consolidated-profit-and-loss')
            <table>
                <thead><tr><th>Branch</th><th>Total Pendapatan</th><th>Total Biaya</th><th>Laba Rugi</th></tr></thead>
                <tbody>
                    @foreach ($rows as $row)
                        <tr>
                            <td>{{ $row['branch_name'] }}</td>
                            <td class="right">Rp {{ number_format((float) $row['total_pendapatan'], 2, ',', '.') }}</td>
                            <td class="right">Rp {{ number_format((float) $row['total_biaya'], 2, ',', '.') }}</td>
                            <td class="right">Rp {{ number_format((float) $row['laba_rugi'], 2, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </body>
</html>
