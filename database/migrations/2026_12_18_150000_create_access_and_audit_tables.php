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
        // Minimal versions. Milestones 2 and 3 add the remaining columns.
        Schema::create('institutions', function (Blueprint $table) {
            $table->id();
            $table->ulid('public_id')->unique();
            $table->string('name')->unique();
            $table->timestamps();
        });

        Schema::create('organisations', function (Blueprint $table) {
            $table->id();
            $table->ulid('public_id')->unique();
            $table->string('type', 20);
            $table->string('name');
            $table->string('contact_email');
            $table->timestamps();
        });
        DB::statement("ALTER TABLE organisations ADD CONSTRAINT organisations_type_check CHECK (type IN ('individual', 'business', 'institution'))");

        Schema::create('student_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $table->timestamps();
        });

        Schema::create('role_assignments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('role', 40);
            $table->foreignId('organisation_id')->nullable()->constrained()->cascadeOnDelete();
            $table->foreignId('institution_id')->nullable()->constrained()->cascadeOnDelete();
            $table->foreignId('granted_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestampTz('revoked_at')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'revoked_at']);
            $table->index('organisation_id');
            $table->index('institution_id');
        });

        // An organisation role can only belong to an organisation, and so on.
        DB::statement(<<<'SQL'
            ALTER TABLE role_assignments ADD CONSTRAINT role_assignments_scope_check CHECK (
                CASE
                    WHEN role LIKE 'org\_%' THEN organisation_id IS NOT NULL AND institution_id IS NULL
                    WHEN role LIKE 'inst\_%' THEN institution_id IS NOT NULL AND organisation_id IS NULL
                    ELSE organisation_id IS NULL AND institution_id IS NULL
                END
            )
        SQL);

        // One current role per person in each place.
        DB::statement('CREATE UNIQUE INDEX role_assignments_one_current ON role_assignments (user_id, organisation_id, institution_id) NULLS NOT DISTINCT WHERE revoked_at IS NULL');

        Schema::create('invitations', function (Blueprint $table) {
            $table->id();
            $table->string('email');
            $table->string('role', 40);
            $table->foreignId('organisation_id')->nullable()->constrained()->cascadeOnDelete();
            $table->foreignId('institution_id')->nullable()->constrained()->cascadeOnDelete();
            $table->foreignId('invited_by')->nullable()->constrained('users')->nullOnDelete();
            $table->char('token_hash', 64)->unique();
            $table->timestampTz('expires_at');
            $table->timestampTz('accepted_at')->nullable();
            $table->timestampTz('revoked_at')->nullable();
            $table->timestamps();
        });
        DB::statement(<<<'SQL'
            ALTER TABLE invitations ADD CONSTRAINT invitations_scope_check CHECK (
                (role LIKE 'org\_%' AND organisation_id IS NOT NULL AND institution_id IS NULL)
                OR (role LIKE 'inst\_%' AND institution_id IS NOT NULL AND organisation_id IS NULL)
            )
        SQL);
        DB::statement('CREATE UNIQUE INDEX invitations_one_open ON invitations (email, organisation_id, institution_id) NULLS NOT DISTINCT WHERE accepted_at IS NULL AND revoked_at IS NULL');

        // No foreign keys: entries must outlive the records they describe.
        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('actor_id')->nullable();
            $table->string('action', 60);
            $table->string('subject_type', 60);
            $table->unsignedBigInteger('subject_id');
            $table->unsignedBigInteger('organisation_id')->nullable();
            $table->unsignedBigInteger('institution_id')->nullable();
            $table->jsonb('changes');
            $table->ipAddress()->nullable();
            $table->timestampTz('occurred_at')->useCurrent();

            $table->index(['subject_type', 'subject_id']);
            $table->index(['actor_id', 'occurred_at']);
            $table->index('occurred_at');
        });
        DB::unprepared(<<<'SQL'
            CREATE OR REPLACE FUNCTION refuse_audit_log_change() RETURNS trigger LANGUAGE plpgsql AS $$
            BEGIN
                RAISE EXCEPTION 'The audit log cannot be changed';
            END $$;

            CREATE TRIGGER audit_logs_no_change BEFORE UPDATE OR DELETE ON audit_logs
                FOR EACH ROW EXECUTE FUNCTION refuse_audit_log_change();
            CREATE TRIGGER audit_logs_no_truncate BEFORE TRUNCATE ON audit_logs
                FOR EACH STATEMENT EXECUTE FUNCTION refuse_audit_log_change();
        SQL);

        $this->moveExistingRoles();

        Schema::table('users', fn (Blueprint $table) => $table->dropColumn('role'));
    }

    private function moveExistingRoles(): void
    {
        $now = now();

        foreach (DB::table('users')->orderBy('id')->get(['id', 'name', 'email', 'role']) as $user) {
            if ($user->role === 'student') {
                DB::table('student_profiles')->insert(['user_id' => $user->id, 'created_at' => $now, 'updated_at' => $now]);

                continue;
            }

            DB::table('role_assignments')->insert([
                'user_id' => $user->id,
                'role' => $user->role === 'admin' ? 'super_admin' : 'org_owner',
                'organisation_id' => $user->role === 'admin' ? null : DB::table('organisations')->insertGetId([
                    'public_id' => (string) Str::ulid(),
                    'type' => 'individual',
                    'name' => $user->name,
                    'contact_email' => $user->email,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]),
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }

    public function down(): void
    {
        Schema::table('users', fn (Blueprint $table) => $table->string('role')->default('student'));
        DB::statement("UPDATE users SET role = 'admin' WHERE id IN (SELECT user_id FROM role_assignments WHERE role = 'super_admin' AND revoked_at IS NULL)");
        DB::statement("UPDATE users SET role = 'landlord' WHERE role = 'student' AND id IN (SELECT user_id FROM role_assignments WHERE role = 'org_owner' AND revoked_at IS NULL)");

        Schema::dropIfExists('audit_logs');
        DB::statement('DROP FUNCTION IF EXISTS refuse_audit_log_change()');
        Schema::dropIfExists('invitations');
        Schema::dropIfExists('role_assignments');
        Schema::dropIfExists('student_profiles');
        Schema::dropIfExists('organisations');
        Schema::dropIfExists('institutions');
    }
};
