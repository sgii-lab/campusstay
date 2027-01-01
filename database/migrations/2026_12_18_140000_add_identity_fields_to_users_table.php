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
        // PostgreSQL compares text exactly, so store every email in lower case.
        DB::statement('UPDATE users SET email = lower(email)');

        Schema::table('users', function (Blueprint $table) {
            $table->ulid('public_id')->nullable()->unique();
            $table->char('country_code', 2)->default('ZW');
            $table->date('date_of_birth')->nullable();
            $table->string('status', 20)->default('active');
            $table->timestampTz('suspended_at')->nullable();
            $table->foreignId('suspended_by')->nullable()->constrained('users')->nullOnDelete();
            $table->text('suspension_reason')->nullable();
            $table->text('app_authentication_secret')->nullable();
            $table->text('app_authentication_recovery_codes')->nullable();
        });

        foreach (DB::table('users')->pluck('id') as $id) {
            DB::table('users')->where('id', $id)->update(['public_id' => (string) Str::ulid()]);
        }

        DB::statement('ALTER TABLE users ALTER COLUMN public_id SET NOT NULL');
        DB::statement("ALTER TABLE users ADD CONSTRAINT users_status_check CHECK (status IN ('active', 'suspended', 'closed'))");
        DB::statement('ALTER TABLE users ADD CONSTRAINT users_email_lowercase_check CHECK (email = lower(email))');

        Schema::create('consents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('document', 30);
            $table->string('version', 30);
            $table->timestampTz('accepted_at');
            $table->timestampTz('withdrawn_at')->nullable();
            $table->timestamps();

            $table->unique(['user_id', 'document', 'version']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('consents');

        DB::statement('ALTER TABLE users DROP CONSTRAINT users_status_check');
        DB::statement('ALTER TABLE users DROP CONSTRAINT users_email_lowercase_check');

        Schema::table('users', function (Blueprint $table) {
            $table->dropConstrainedForeignId('suspended_by');
            $table->dropColumn([
                'public_id', 'country_code', 'date_of_birth', 'status', 'suspended_at',
                'suspension_reason', 'app_authentication_secret', 'app_authentication_recovery_codes',
            ]);
        });
    }
};
