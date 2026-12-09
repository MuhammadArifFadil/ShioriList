<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique(['email']);
        });

        Schema::table('users', function (Blueprint $table) {
            $table->text('email')->change();
            $table->string('email_hash', 64)->nullable()->after('email');
        });

        $appKey = (string) config('app.key');

        $users = DB::table('users')->get();
        foreach ($users as $user) {
            $plainEmail = $user->email;
            try {
                $plainEmail = Crypt::decryptString($user->email);
            } catch (\Throwable $e) {
                // Existing plaintext email
            }

            $hash = hash_hmac('sha256', mb_strtolower(trim($plainEmail)), $appKey);

            DB::table('users')->where('id', $user->id)->update([
                'email' => Crypt::encryptString($plainEmail),
                'email_hash' => $hash,
            ]);
        }

        Schema::table('users', function (Blueprint $table) {
            $table->unique('email_hash');
        });

        $sessions = DB::table('sessions')->whereNotNull('ip_address')->get();
        foreach ($sessions as $session) {
            if (filter_var($session->ip_address, FILTER_VALIDATE_IP)) {
                DB::table('sessions')->where('id', $session->id)->update([
                    'ip_address' => substr(hash_hmac('sha256', $session->ip_address, $appKey), 0, 32),
                ]);
            }
        }
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique(['email_hash']);
            $table->dropColumn('email_hash');
            $table->string('email', 150)->unique()->change();
        });
    }
};
