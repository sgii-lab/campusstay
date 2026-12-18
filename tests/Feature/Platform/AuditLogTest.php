<?php

namespace Tests\Feature\Platform;

use App\Models\User;
use App\Modules\Identity\Actions\DeleteAccount;
use App\Modules\Identity\Actions\GrantRole;
use App\Modules\Identity\Actions\ReinstateUser;
use App\Modules\Identity\Actions\RevokeRole;
use App\Modules\Identity\Actions\SuspendUser;
use App\Modules\Identity\Enums\Role;
use App\Modules\Platform\Actions\RecordAudit;
use App\Modules\Platform\Models\AuditLog;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Mockery\MockInterface;
use PHPUnit\Framework\Attributes\DataProvider;
use RuntimeException;
use Tests\TestCase;

class AuditLogTest extends TestCase
{
    use RefreshDatabase;

    #[DataProvider('changes')]
    public function test_entries_cannot_be_changed_or_removed(string $sql): void
    {
        $user = User::factory()->create();
        app(RecordAudit::class)('test.entry', $user);

        try {
            DB::transaction(fn () => DB::unprepared($sql));
            $this->fail('The audit log was changed.');
        } catch (QueryException $exception) {
            $this->assertStringContainsString('The audit log cannot be changed', $exception->getMessage());
        }

        $this->assertDatabaseHas('audit_logs', ['action' => 'test.entry']);
    }

    /**
     * @return array<int, array{string}>
     */
    public static function changes(): array
    {
        return [["UPDATE audit_logs SET action = 'x'"], ['DELETE FROM audit_logs'], ['TRUNCATE audit_logs']];
    }

    public function test_sensitive_actions_record_who_what_and_when(): void
    {
        $admin = User::factory()->admin()->create();
        $user = User::factory()->create();
        $start = (int) AuditLog::query()->max('id');

        app(SuspendUser::class)($user, $admin, 'Fraud report');
        app(ReinstateUser::class)($user, $admin);
        app(GrantRole::class)($user, Role::Support, null, $admin);
        app(RevokeRole::class)($user, null, $admin);

        $entries = AuditLog::query()->where('id', '>', $start)->orderBy('id')->get();
        $this->assertSame(['user.suspended', 'user.reinstated', 'role.granted', 'role.revoked'], $entries->pluck('action')->all());
        $this->assertSame([$admin->id], $entries->pluck('actor_id')->unique()->all());
        $this->assertSame([$user->id], $entries->pluck('subject_id')->unique()->all());
        $this->assertSame(['reason' => 'Fraud report'], $entries[0]->changes);
        $this->assertSame('127.0.0.1', $entries[0]->getAttribute('ip_address'));
    }

    public function test_nothing_changes_if_the_entry_cannot_be_written(): void
    {
        $admin = User::factory()->admin()->create();
        $user = User::factory()->create();
        $this->mock(RecordAudit::class, fn (MockInterface $mock) => $mock->shouldReceive('__invoke')->andThrow(new RuntimeException));

        try {
            app(SuspendUser::class)($user, $admin, 'Fraud report');
            $this->fail('The suspension went through without an audit entry.');
        } catch (RuntimeException) {
            $this->assertTrue($user->fresh()->isActive());
        }
    }

    public function test_entries_outlive_the_account(): void
    {
        $user = User::factory()->student()->create();

        app(DeleteAccount::class)($user);

        $this->assertModelMissing($user);
        $this->assertDatabaseHas('audit_logs', ['action' => 'user.deleted', 'subject_id' => $user->id, 'actor_id' => $user->id]);
    }

    public function test_passwords_never_reach_the_log(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->put('/password', [
            'current_password' => 'password', 'password' => 'super-secret-1', 'password_confirmation' => 'super-secret-1',
        ]);

        $entry = AuditLog::query()->where('action', 'user.password_changed')->sole();
        $this->assertSame([], $entry->changes);
    }

    public function test_platform_sign_ins_are_recorded_and_ordinary_ones_are_not(): void
    {
        Auth::login(User::factory()->student()->create());
        $this->assertDatabaseMissing('audit_logs', ['action' => 'platform.signed_in']);

        Auth::login(User::factory()->admin()->create());
        $this->assertDatabaseHas('audit_logs', ['action' => 'platform.signed_in']);
    }
}
