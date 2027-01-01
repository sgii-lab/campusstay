<?php

namespace Tests\Feature\Platform;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use PHPUnit\Framework\Attributes\DataProvider;
use RuntimeException;
use Tests\TestCase;

class DatabaseTest extends TestCase
{
    use RefreshDatabase;

    public function test_required_extensions_are_available(): void
    {
        $extensions = DB::table('pg_extension')->pluck('extname');

        $this->assertContains('postgis', $extensions);
        $this->assertContains('btree_gist', $extensions);
    }

    public function test_the_guard_accepts_the_test_database(): void
    {
        $this->expectNotToPerformAssertions();

        self::assertSafeDatabase(DB::connection()->getDatabaseName());
    }

    #[DataProvider('unsafeDatabases')]
    public function test_the_guard_refuses_any_other_database(?string $database): void
    {
        $this->expectException(RuntimeException::class);

        self::assertSafeDatabase($database);
    }

    /**
     * @return array<int, array{?string}>
     */
    public static function unsafeDatabases(): array
    {
        return [['campusstay'], ['campusstay_db'], [''], [null]];
    }
}
