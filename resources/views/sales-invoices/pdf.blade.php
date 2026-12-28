<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <style>
            body { font-family: DejaVu Sans, sans-serif; color: #0f172a; font-size: 12px; }
            .container { width: 100%; }
            .header { border-bottom: 1px solid #cbd5e1; padding-bottom: 16px; margin-bottom: 24px; }
            .title { font-size: 26px; font-weight: 700; margin: 0 0 8px; }
            .muted { color: #64748b; font-size: 11px; }
            .meta-table, .line-table { width: 100%; border-collapse: collapse; }
            .meta-table td { padding: 8px 0; vertical-align: top; }
            .line-table th, .line-table td { border: 1px solid #cbd5e1; padding: 10px; }
            .line-table th { background: #f8fafc; text-align: left; font-size: 11px; text-transform: uppercase; color: #475569; }
            .text-right { text-align: right; }
            .section { margin-top: 20px; }
            .badge { display: inline-block; padding: 4px 8px; border-radius: 999px; font-size: 10px; font-weight: 700; text-transform: uppercase; }
            .badge-paid { background: #ecfdf5; color: #047857; }
            .badge-partial { background: #eff6ff; color: #1d4ed8; }
            .badge-unpaid { background: #fffbeb; color: #b45309; }
        </style>
    </head>
    <body>
        <div class="container">
            <div class="header">
                <div style="float: left;">
                    <div class="muted">ERP Accounting</div>
                    <h1 class="title">Sales Invoice</h1>
                    <div class="muted">Dokumen invoice penjualan</div>
                </div>
                <div style="float: right; text-align: right;">
                    <div><strong>{{ $salesInvoice->invoice_no }}</strong></div>
                    <div>{{ $salesInvoice->tanggal->format('d M Y') }}</div>
                    <div>{{ $salesInvoice->branch?->name ?? '-' }}</div>
                </div>
                <div style="clear: both;"></div>
            </div>

            <table class="meta-table">
                <tr>
                    <td width="50%">
                        <div class="muted">Customer</div>
                        <div><strong>{{ $salesInvoice->customer?->name ?? '-' }}</strong></div>
                    </td>
                    <td width="50%">
                        <div class="muted">Due Date</div>
                        <div><strong>{{ $salesInvoice->jatuh_tempo->format('d M Y') }}</strong></div>
                    </td>
                </tr>
                <tr>
                    <td width="50%">
                        <div class="muted">Payment Status</div>
                        <div>
                            <span class="badge {{ $salesInvoice->status_paid === 'paid' ? 'badge-paid' : ($salesInvoice->status_paid === 'partial' ? 'badge-partial' : 'badge-unpaid') }}">
                                {{ strtoupper($salesInvoice->status_paid) }}
                            </span>
                        </div>
                    </td>
                    <td width="50%">
                        <div class="muted">Remaining Amount</div>
                        <div><strong>Rp {{ number_format((float) $salesInvoice->remaining_amount, 2, ',', '.') }}</strong></div>
                    </td>
                </tr>
                <tr>
                    <td colspan="2">
                        <div class="muted">Invoice Note</div>
                        <div>{{ $invoiceNote ?: '-' }}</div>
                    </td>
                </tr>
            </table>

            <div class="section">
                <table class="line-table">
                    <thead>
                        <tr>
                            <th width="8%">No</th>
                            <th width="26%">Item</th>
                            <th>Description</th>
                            <th width="22%" class="text-right">Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($invoiceRows as $index => $row)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $row['item_name'] ?: '-' }}</td>
                                <td>{{ $row['description'] ?: '-' }}</td>
                                <td class="text-right">Rp {{ number_format((float) $row['amount'], 2, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4">Belum ada rincian item invoice.</td>
                            </tr>
                        @endforelse
                        <tr>
                            <td colspan="3" class="text-right"><strong>Total</strong></td>
                            <td class="text-right"><strong>Rp {{ number_format((float) $salesInvoice->total, 2, ',', '.') }}</strong></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </body>
</html>
