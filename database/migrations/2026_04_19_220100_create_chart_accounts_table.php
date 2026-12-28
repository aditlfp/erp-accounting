<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('chart_accounts', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->string('kd_account')->unique();
            $table->string('nm_account');
            $table->uuid('type_account_id');
            $table->string('currency', 10)->default('IDR');
            $table->string('saldo_normal', 20);
            $table->unsignedTinyInteger('level')->default(1);
            $table->text('keterangan')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->foreign('type_account_id')
                ->references('uuid')
                ->on('type_accounts')
                ->cascadeOnUpdate()
                ->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('chart_accounts');
    }
};
