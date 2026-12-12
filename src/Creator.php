<?php

namespace Lucinda\UnitTest;

use Lucinda\UnitTest\Exceptions\Exception;
use Lucinda\UnitTest\Runner\ClassInfo;
use Lucinda\UnitTest\Runner\ClassesFinder;
use Lucinda\UnitTest\Creator\TestClass;

/**
 * Creates unit tests for a library based on sources and tests folder
 */
class Creator
{
    /**
     * Source directory currently being matched to its tests
     */
    private string $sourcesFolder = "";
    /**
     * Test directory receiving generated classes and methods
     */
    private string $testsFolder = "";

    /**
     * UnitTest creator constructor.
     *
     * @param Configuration $configuration Configuration governing this
     * operation
     * @throws Exception If test configuration, discovery or execution cannot
     * complete
     */
    public function __construct(Configuration $configuration)
    {
        $apis = $configuration->getAPIs();
        foreach ($apis as $api) {
            $this->sourcesFolder = $api->getSourcesPath();
            $this->testsFolder = $api->getTestsPath();
            $sourcesFinder = new ClassesFinder($this->sourcesFolder);
            $testsFinder = new ClassesFinder($this->testsFolder);
            $this->execute(
                $sourcesFinder->getResults(),
                $testsFinder->getResults()
            );
        }
    }

    /**
     * Matches sources to tests and creates tests if not present
     *
     * @param array<string, ClassInfo> $sourceFiles List of source classes/files
     * found along with adjacent info.
     * @param array<string, ClassInfo> $testFiles List of test classes/files
     * found along with adjacent info.
     * @throws Exception If test configuration, discovery or execution cannot
     * complete
     */
    private function execute(array $sourceFiles, array $testFiles): void
    {
        foreach ($sourceFiles as $infoSrc) {
            if (
                $infoSrc->isAbstract || $infoSrc->isInterface
                    || $infoSrc->isEnum
            ) {
                continue;
            }
            $srcClassName = $infoSrc->className;
            $testClassName = $srcClassName . "Test";
            $srcNamespace = $infoSrc->namespace;
            $testNamespace = ($srcNamespace ? "Test\\" . $srcNamespace : "");
            $testFileLocation = str_replace(
                [$this->sourcesFolder, ".php"],
                [$this->testsFolder, "Test.php"],
                $infoSrc->filePath
            );
            $testClassNameNamespaced = ($testNamespace ? $testNamespace
                . "\\" : "") . $testClassName;
            // check if class is covered
            if (!isset($testFiles[$testClassNameNamespaced])) {
                $this->createClass(
                    $testClassName,
                    $testNamespace,
                    $testFileLocation,
                    $infoSrc->methods
                );
            } elseif (
                $testNamespace != $testFiles[$testClassNameNamespaced]
                    ->namespace
            ) {
                throw new Exception(
                    "Class " . $testClassName . " should belong to " .
                        "namespace " . $testNamespace
                );
            } else {
                $this->updateClass(
                    $testClassNameNamespaced,
                    $testClassName,
                    $testNamespace,
                    $testFileLocation,
                    $infoSrc->methods,
                    $testFiles
                );
            }
        }
    }

    /**
     * Creates unit test class automatically
     *
     * @param string $testClassName Unqualified name of the generated test class
     * @param string $testNamespace Namespace containing the generated test
     * class
     * @param string $testFileLocation Filesystem destination of the generated
     * test class
     * @param string[] $methods Public method names discovered on the
     * declaration
     * @return void No return value
     */
    private function createClass(
        string $testClassName,
        string $testNamespace,
        string $testFileLocation,
        array $methods
    ): void {
        $test = new TestClass(
            $testClassName,
            $testNamespace,
            $testFileLocation
        );
        $test->create($methods);
    }

    /**
     * Adds missing methods to be covered in existing unit tests classes
     *
     * @param string $testClassNameNamespaced Fully qualified test class name
     * used as a filter
     * @param string $testClassName Unqualified name of the generated test class
     * @param string $testNamespace Namespace containing the generated test
     * class
     * @param string $testFileLocation Filesystem destination of the generated
     * test class
     * @param string[] $methods Public method names discovered on the
     * declaration
     * @param array<string, ClassInfo> $testFiles Test declarations indexed by
     * fully qualified class name
     * @return void No return value
     */
    private function updateClass(
        string $testClassNameNamespaced,
        string $testClassName,
        string $testNamespace,
        string $testFileLocation,
        array $methods,
        array $testFiles
    ): void {
        $methodsMissing = [];
        foreach ($methods as $method) {
            if (
                !isset($testFiles[$testClassNameNamespaced]->methods[$method])
            ) {
                $methodsMissing[] = $method;
            }
        }
        if (!empty($methodsMissing)) {
            $test = new TestClass(
                $testClassName,
                $testNamespace,
                $testFileLocation
            );
            $test->update($methodsMissing);
        }
    }
}
