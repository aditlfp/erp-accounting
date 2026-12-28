<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('journal_details', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->uuid('journal_id');
            $table->uuid('chart_account_id');
            $table->string('posisi', 20);
            $table->decimal('nominal', 18, 2);
            $table->timestamps();

            $table->foreign('journal_id')
                ->references('uuid')
                ->on('journals')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();

            $table->foreign('chart_account_id')
                ->references('uuid')
                ->on('chart_accounts')
                ->cascadeOnUpdate()
                ->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('journal_details');
    }
};
