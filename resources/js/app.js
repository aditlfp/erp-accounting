import './bootstrap';
import './workspace-search';

import Alpine from 'alpinejs';

window.deviceKeyStore = {
    storageKey: 'erp-accounting-device-key',
    fallbackRandom() {
        return `device-${Date.now()}-${Math.random().toString(36).slice(2, 12)}`;
    },
    create() {
        return window.crypto?.randomUUID?.() ?? this.fallbackRandom();
    },
    get() {
        const existingValue = window.localStorage.getItem(this.storageKey);

        if (existingValue) {
            return existingValue;
        }

        const newValue = this.create();

        window.localStorage.setItem(this.storageKey, newValue);

        return newValue;
    },
};

window.deviceKeyField = () => ({
    deviceKey: '',
    init() {
        this.deviceKey = window.deviceKeyStore.get();
    },
});

window.journalForm = ({ initialDebitRows = [], initialCreditRows = [], chartAccountOptions = {} }) => ({
    chartAccountOptions,
    initialDebitRows: JSON.parse(JSON.stringify(initialDebitRows)),
    initialCreditRows: JSON.parse(JSON.stringify(initialCreditRows)),
    debitRows: JSON.parse(JSON.stringify(initialDebitRows)),
    creditRows: JSON.parse(JSON.stringify(initialCreditRows)),
    emptyRow() {
        return {
            chart_account_id: '',
            nominal: '',
        };
    },
    addRow(type) {
        if (type === 'debit') {
            this.debitRows.push(this.emptyRow());
            return;
        }

        this.creditRows.push(this.emptyRow());
    },
    removeRow(type, index) {
        const rows = type === 'debit' ? this.debitRows : this.creditRows;

        if (rows.length === 1) {
            rows[0] = this.emptyRow();
            return;
        }

        rows.splice(index, 1);
    },
    resetRows() {
        this.debitRows = JSON.parse(JSON.stringify(this.initialDebitRows.length ? this.initialDebitRows : [this.emptyRow()]));
        this.creditRows = JSON.parse(JSON.stringify(this.initialCreditRows.length ? this.initialCreditRows : [this.emptyRow()]));
    },
    rowTotal(rows) {
        return rows.reduce((total, row) => total + (parseFloat(row.nominal) || 0), 0);
    },
    currency(value) {
        return new Intl.NumberFormat('id-ID', {
            style: 'currency',
            currency: 'IDR',
            minimumFractionDigits: 2,
        }).format(value || 0);
    },
    get totalDebit() {
        return this.rowTotal(this.debitRows);
    },
    get totalCredit() {
        return this.rowTotal(this.creditRows);
    },
    get balanceStatus() {
        const difference = Number((this.totalDebit - this.totalCredit).toFixed(2));

        if (Math.abs(difference) < 0.01) {
            return { label: 'Balanced', variant: 'success', difference: 0 };
        }

        if (difference > 0) {
            return { label: 'Debit lebih besar', variant: 'warning', difference };
        }

        return { label: 'Kredit lebih besar', variant: 'danger', difference: Math.abs(difference) };
    },
    get balanceBadgeClass() {
        return {
            'bg-emerald-50 text-emerald-700': this.balanceStatus.variant === 'success',
            'bg-amber-50 text-amber-700': this.balanceStatus.variant === 'warning',
            'bg-red-50 text-red-700': this.balanceStatus.variant === 'danger',
        };
    },
    get balanceDifferenceLabel() {
        if (this.balanceStatus.difference === 0) {
            return 'Debit dan kredit sudah seimbang.';
        }

        return `Selisih ${this.currency(this.balanceStatus.difference)}`;
    },
});

window.salesInvoiceForm = ({ initialRows = [], initialPaidAmount = 0 }) => ({
    initialRows: JSON.parse(JSON.stringify(initialRows)),
    paidAmount: parseFloat(initialPaidAmount) || 0,
    itemRows: JSON.parse(JSON.stringify(initialRows)),
    emptyRow() {
        return {
            item_name: '',
            description: '',
            amount: '',
        };
    },
    addRow() {
        this.itemRows.push(this.emptyRow());
    },
    removeRow(index) {
        if (this.itemRows.length === 1) {
            this.itemRows[0] = this.emptyRow();
            return;
        }

        this.itemRows.splice(index, 1);
    },
    resetRows() {
        this.itemRows = JSON.parse(JSON.stringify(this.initialRows.length ? this.initialRows : [this.emptyRow()]));
    },
    currency(value) {
        return new Intl.NumberFormat('id-ID', {
            style: 'currency',
            currency: 'IDR',
            minimumFractionDigits: 2,
        }).format(value || 0);
    },
    rowTotal(rows) {
        return rows.reduce((total, row) => total + (parseFloat(row.amount) || 0), 0);
    },
    get subtotal() {
        return this.rowTotal(this.itemRows);
    },
    get total() {
        return this.subtotal;
    },
    get remainingAmount() {
        return Number(Math.max(this.total - this.paidAmount, 0).toFixed(2));
    },
    get paymentStatus() {
        if (this.paidAmount <= 0) {
            return { label: 'Unpaid', variant: 'warning' };
        }

        if (this.remainingAmount <= 0.009) {
            return { label: 'Paid', variant: 'success' };
        }

        return { label: 'Partial', variant: 'info' };
    },
    get paymentBadgeClass() {
        return {
            'bg-emerald-50 text-emerald-700': this.paymentStatus.variant === 'success',
            'bg-blue-50 text-blue-700': this.paymentStatus.variant === 'info',
            'bg-amber-50 text-amber-700': this.paymentStatus.variant === 'warning',
        };
    },
});

window.receivablePaymentForm = ({ selectedCustomerId = '', selectedInvoiceId = '', invoices = {} }) => ({
    selectedCustomerId,
    selectedInvoiceId,
    invoices,
    currency(value) {
        return new Intl.NumberFormat('id-ID', {
            style: 'currency',
            currency: 'IDR',
            minimumFractionDigits: 2,
        }).format(value || 0);
    },
    get invoiceOptions() {
        return Object.values(this.invoices).filter((invoice) => {
            if (!this.selectedCustomerId) {
                return true;
            }

            return invoice.customer_id === this.selectedCustomerId;
        });
    },
    get selectedInvoice() {
        return this.invoices[this.selectedInvoiceId] ?? null;
    },
    onCustomerChange() {
        if (!this.selectedInvoice) {
            return;
        }

        if (this.selectedInvoice.customer_id !== this.selectedCustomerId) {
            this.selectedInvoiceId = '';
        }
    },
});

window.payablePaymentForm = ({ selectedSupplierId = '', selectedInvoiceId = '', invoices = {} }) => ({
    selectedSupplierId,
    selectedInvoiceId,
    invoices,
    currency(value) {
        return new Intl.NumberFormat('id-ID', {
            style: 'currency',
            currency: 'IDR',
            minimumFractionDigits: 2,
        }).format(value || 0);
    },
    get invoiceOptions() {
        return Object.values(this.invoices).filter((invoice) => {
            if (!this.selectedSupplierId) {
                return true;
            }

            return invoice.supplier_id === this.selectedSupplierId;
        });
    },
    get selectedInvoice() {
        return this.invoices[this.selectedInvoiceId] ?? null;
    },
    onSupplierChange() {
        if (!this.selectedInvoice) {
            return;
        }

        if (this.selectedInvoice.supplier_id !== this.selectedSupplierId) {
            this.selectedInvoiceId = '';
        }
    },
});

window.Alpine = Alpine;

Alpine.start();
