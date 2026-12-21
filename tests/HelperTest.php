<?php

namespace Larapack\Dd\Tests;

use PHPUnit\Framework\TestCase;

class HelperTest extends TestCase
{
    public function testHelpersAreDefined()
    {
        $this->assertTrue(function_exists('dd'));
        $this->assertTrue(function_exists('d'));
    }

    public function testDDumpsEveryArgumentAndKeepsRunning()
    {
        [$output, $exitCode] = $this->runFixture('d.php');

        $this->assertStringContainsString('"first"', $output);
        $this->assertStringContainsString('"second" => 2', $output);
        $this->assertStringContainsString('still running', $output);
        $this->assertSame(0, $exitCode);
    }

    public function testDdDumpsEveryArgumentAndStops()
    {
        [$output, $exitCode] = $this->runFixture('dd.php');

        $this->assertStringContainsString('"first"', $output);
        $this->assertStringContainsString('"second"', $output);
        $this->assertStringNotContainsString('should not be printed', $output);
        $this->assertSame(1, $exitCode);
    }

    /**
     * Run a fixture in its own PHP process, since dd() ends the script
     * and VarDumper writes straight to STDOUT on the command line.
     *
     * @return array{0: string, 1: int}
     */
    private function runFixture($fixture)
    {
        $command = escapeshellarg(PHP_BINARY).' '.escapeshellarg(__DIR__.'/fixtures/'.$fixture).' 2>&1';

        exec($command, $lines, $exitCode);

        return [implode("\n", $lines), $exitCode];
    }
}
