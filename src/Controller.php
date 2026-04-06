<?php

namespace Lucinda\UnitTest;

use Lucinda\UnitTest\Runner\UnitTest;

/**
 * Controls unit tests creation, execution and display
 */
abstract class Controller
{
    /**
     * Reads unit tests configuration based on XML file and development environment
     *
     * @param  string  $xmlFilePath
     * @param  string  $developmentEnvironment=
     * @param  ?string $testClassNameNamespaced Optional test class filter (fully qualified class name).
     * @throws Exception
     */
    public function __construct(
        string $xmlFilePath,
        string $developmentEnvironment,
        ?string $testClassNameNamespaced = null
    )
    {
        $configuration = new Configuration($xmlFilePath, $developmentEnvironment);

        new Creator($configuration);

        $runner = new Runner($configuration, $testClassNameNamespaced);
        $this->handle($runner->getResults());
    }

    /**
     * Handles unit test results by storing or displaying them.
     *
     * @param UnitTest[] $results
     */
    abstract protected function handle(array $results): void;
}
