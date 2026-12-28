<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sales_invoices', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->string('invoice_no')->unique();
            $table->uuid('customer_id');
            $table->uuid('cabang_id');
            $table->date('tanggal');
            $table->date('jatuh_tempo');
            $table->decimal('total', 18, 2)->default(0);
            $table->decimal('paid_amount', 18, 2)->default(0);
            $table->decimal('remaining_amount', 18, 2)->default(0);
            $table->string('status_paid', 50)->default('unpaid');
            $table->text('keterangan')->nullable();
            $table->uuid('created_by');
            $table->timestamps();

            $table->foreign('customer_id')
                ->references('uuid')
                ->on('customers')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            $table->foreign('cabang_id')
                ->references('uuid')
                ->on('branches')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            $table->foreign('created_by')
                ->references('uuid')
                ->on('users')
                ->cascadeOnUpdate()
                ->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sales_invoices');
    }
};
