<?php

namespace Devkit\Tests\Core\Support;

use FilesystemIterator;
use PHPUnit\Framework\TestCase;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;

/**
 * Compile-time deprecations in autoloaded helpers surface in every consumer
 * process, so src/ must compile silently on the newest PHP in the matrix.
 */
class SourceDeprecationTest extends TestCase
{
    public function testSourceCompilesWithoutDeprecations()
    {
        if (PHP_VERSION_ID < 80400) {
            $this->markTestSkipped('Implicit nullable parameters are only deprecated from PHP 8.4.');
        }

        $files = array();
        $iterator = new RecursiveIteratorIterator(
            new RecursiveDirectoryIterator(dirname(__DIR__, 3) . '/src', FilesystemIterator::SKIP_DOTS)
        );
        foreach ($iterator as $file) {
            if ($file->getExtension() === 'php') {
                $files[] = escapeshellarg($file->getPathname());
            }
        }
        $this->assertNotEmpty($files);

        // `php -l` accepts several files per call since PHP 8.3.
        exec(
            escapeshellarg(PHP_BINARY)
            . ' -d display_errors=1 -d log_errors=0 -d error_reporting=-1 -l '
            . implode(' ', $files) . ' 2>&1',
            $output,
            $exit
        );

        $problems = preg_grep('/^(No syntax errors detected|\s*$)/', $output, PREG_GREP_INVERT);

        $this->assertSame(array(), array_values($problems));
        $this->assertSame(0, $exit);
    }
}
