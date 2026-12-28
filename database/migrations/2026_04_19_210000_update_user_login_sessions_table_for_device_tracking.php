<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('user_login_sessions', function (Blueprint $table) {
            $table->uuid('uuid')->nullable()->after('id');
            $table->renameColumn('logged_in_at', 'login_at');
            $table->renameColumn('logged_out_at', 'logout_at');
            $table->text('user_agent')->nullable()->after('is_active');
        });

        DB::table('user_login_sessions')
            ->whereNull('uuid')
            ->orderBy('id')
            ->get()
            ->each(function (object $session): void {
                DB::table('user_login_sessions')
                    ->where('id', $session->id)
                    ->update([
                        'uuid' => (string) Str::uuid(),
                    ]);
            });

        Schema::table('user_login_sessions', function (Blueprint $table) {
            $table->uuid('uuid')->nullable(false)->change();
            $table->unique('uuid');
        });
    }

    public function down(): void
    {
        Schema::table('user_login_sessions', function (Blueprint $table) {
            $table->dropUnique(['uuid']);
            $table->dropColumn(['uuid', 'user_agent']);
            $table->renameColumn('login_at', 'logged_in_at');
            $table->renameColumn('logout_at', 'logged_out_at');
        });
    }
};
