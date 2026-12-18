<?php

namespace Tests\Architecture;

use PHPUnit\Framework\TestCase;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;

class ModuleBoundariesTest extends TestCase
{
    /**
     * What each module may use. See docs/SYSTEM_ARCHITECTURE.md.
     */
    private const MAY_USE = [
        'Platform' => [],
        'Identity' => ['Platform'],
        'Institutions' => ['Identity', 'Platform'],
        'Providers' => ['Identity', 'Platform'],
    ];

    public function test_modules_only_depend_on_the_modules_below_them(): void
    {
        $root = dirname(__DIR__, 2).'/app/Modules';
        $checked = 0;

        foreach (new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root, RecursiveDirectoryIterator::SKIP_DOTS)) as $file) {
            $module = explode('/', substr($file->getPathname(), strlen($root) + 1))[0];
            $this->assertArrayHasKey($module, self::MAY_USE, "Add {$module} to this test.");

            preg_match_all('/App\\\\Modules\\\\(\w+)/', (string) file_get_contents($file->getPathname()), $matches);

            foreach (array_unique($matches[1]) as $used) {
                $this->assertContains($used, [$module, ...self::MAY_USE[$module]], "{$file->getPathname()} uses {$used}");
            }

            $checked++;
        }

        $this->assertGreaterThan(20, $checked);
    }
}
