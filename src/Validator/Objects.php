<?php

namespace Lucinda\UnitTest\Validator;

use Lucinda\UnitTest\Result;

/**
 * Series of tests useful to validate object values
 */
class Objects
{
    /**
     * Captured value evaluated by subsequent assertions
     */
    private object $value;

    /**
     * Constructs an object
     *
     * @param object $value Captured value evaluated by subsequent assertions
     */
    public function __construct(object $value)
    {
        $this->value = $value;
    }

    /**
     * Checks if object is of expected instance
     *
     * @param string $expected Expected value compared with the captured subject
     * @param string $message Diagnostic label attached to the assertion result
     * @return Result Assertion result carrying the check outcome and diagnostic
     * label
     */
    public function assertInstanceOf(
        string $expected,
        string $message = ""
    ): Result {
        return new Result($this->value instanceof $expected, $message);
    }

    /**
     * Checks if object is not of expected instance
     *
     * @param string $expected Expected value compared with the captured subject
     * @param string $message Diagnostic label attached to the assertion result
     * @return Result Assertion result carrying the check outcome and diagnostic
     * label
     */
    public function assertNotInstanceOf(
        string $expected,
        string $message = ""
    ): Result {
        return new Result(!($this->value instanceof $expected), $message);
    }
}
