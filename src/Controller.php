<?php

namespace Lucinda\UnitTest;

use Lucinda\UnitTest\Exceptions\Exception;
use Lucinda\UnitTest\Runner\UnitTest;

/**
 * Controls unit tests creation, execution and display
 */
abstract class Controller
{
    /**
     * Reads unit tests configuration based on XML file and development
     * environment
     *
     * @param string $xmlFilePath Path to the XML configuration document
     * @param string $developmentEnvironment Environment selecting the
     * configured test servers
     * @param ?string $testClassNameNamespaced Optional test class filter (fully
     * qualified class name).
     * @throws Exception If test configuration, discovery or execution cannot
     * complete
     */
    public function __construct(
        string $xmlFilePath,
        string $developmentEnvironment,
        ?string $testClassNameNamespaced = null
    ) {
        $configuration = new Configuration(
            $xmlFilePath,
            $developmentEnvironment
        );

        new Creator($configuration);

        $runner = new Runner($configuration, $testClassNameNamespaced);
        $this->handle($runner->getResults());
    }

    /**
     * Handles unit test results by storing or displaying them.
     *
     * @param UnitTest[] $results Executed test methods and their assertion
     * results, in discovery order
     */
    abstract protected function handle(array $results): void;
}
