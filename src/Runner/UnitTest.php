<?php

namespace Lucinda\UnitTest\Runner;

use Lucinda\UnitTest\Result;

/**
 * Struct holding information about an unit test result
 */
class UnitTest
{
    /**
     * Fully qualified class containing the executed test method
     */
    public string $className = "";
    /**
     * Name of the executed test method
     */
    public string $methodName = "";
    /**
     * Assertion result produced by this test method
     */
    public ?Result $result = null;
}
