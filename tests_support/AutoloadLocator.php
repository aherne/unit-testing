<?php

namespace Test\Lucinda\UnitTest\Support;

use Lucinda\UnitTest\Exceptions\FixtureException;

/**
 * Locates a checkout or host application's Composer loader for subprocesses
 */
final class AutoloadLocator
{
    /** Starting directory whose ancestors may own the Composer installation */
    private string $directory;

    /**
     * Captures the directory containing the calling test utility
     *
     * @param string $directory Absolute test or package directory
     */
    public function __construct(string $directory)
    {
        $this->directory = $directory;
    }

    /**
     * Finds the nearest enclosing Composer installation without creating files
     *
     * @return string Absolute readable vendor/autoload.php path
     * @throws FixtureException If no enclosing Composer installation exists
     */
    public function getPath(): string
    {
        $directory = $this->directory;
        while (true) {
            $path = $directory . '/vendor/autoload.php';
            if (is_file($path)) {
                return $path;
            }
            $parent = dirname($directory);
            if ($parent === $directory) {
                throw new FixtureException('Composer autoloader not found');
            }
            $directory = $parent;
        }
    }
}
