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
        Schema::table('users', function (Blueprint $table) {
            $table->uuid('uuid')->nullable()->after('id');
            $table->string('username')->nullable()->after('name');
            $table->boolean('is_active')->default(true)->after('password');
        });

        DB::table('users')
            ->orderBy('id')
            ->get()
            ->each(function (object $user): void {
                $baseUsername = Str::slug((string) $user->name, '') ?: 'user'.$user->id;
                $username = $baseUsername;
                $counter = 1;

                while (
                    DB::table('users')
                        ->where('username', $username)
                        ->where('id', '!=', $user->id)
                        ->exists()
                ) {
                    $username = $baseUsername.$counter;
                    $counter++;
                }

                DB::table('users')
                    ->where('id', $user->id)
                    ->update([
                        'uuid' => (string) Str::uuid(),
                        'username' => $username,
                    ]);
            });

        Schema::table('users', function (Blueprint $table) {
            $table->uuid('uuid')->nullable(false)->change();
            $table->string('username')->nullable(false)->change();
            $table->unique('uuid');
            $table->unique('username');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique(['uuid']);
            $table->dropUnique(['username']);
            $table->dropColumn(['uuid', 'username', 'is_active']);
        });
    }
};
