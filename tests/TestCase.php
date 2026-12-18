<?php

namespace Tests;

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use RuntimeException;

abstract class TestCase extends BaseTestCase
{
    public const TEST_DATABASE = 'campusstay_test';

    /**
     * Runs before any test can migrate or wipe a database.
     */
    public function createApplication(): Application
    {
        $app = parent::createApplication();

        $connection = $app['config']['database.default'];

        self::assertSafeDatabase(
            $app['db']->connection($connection)->getDatabaseName(),
        );

        return $app;
    }

    public static function assertSafeDatabase(?string $database): void
    {
        if ($database !== self::TEST_DATABASE) {
            throw new RuntimeException(sprintf(
                'Tests stopped: they would erase the database "%s". They may only use "%s". If the configuration is cached, run: php artisan config:clear',
                $database,
                self::TEST_DATABASE,
            ));
        }
    }
}
