<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payable_payments', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->uuid('purchase_invoice_id');
            $table->date('tanggal');
            $table->decimal('nominal', 18, 2);
            $table->string('metode_pembayaran', 100);
            $table->string('reference_no')->nullable();
            $table->text('keterangan')->nullable();
            $table->uuid('created_by');
            $table->timestamps();

            $table->foreign('purchase_invoice_id')
                ->references('uuid')
                ->on('purchase_invoices')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();

            $table->foreign('created_by')
                ->references('uuid')
                ->on('users')
                ->cascadeOnUpdate()
                ->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payable_payments');
    }
};
