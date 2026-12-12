<?php

namespace Lucinda\UnitTest\Validator;

use Lucinda\UnitTest\Result;

/**
 * Defines series of assertions to check variables of type boolean
 */
class Booleans
{
    /**
     * Captured value evaluated by subsequent assertions
     */
    private bool $value;

    /**
     * Constructs a boolean
     *
     * @param bool $value Captured value evaluated by subsequent assertions
     */
    public function __construct(bool $value)
    {
        $this->value = $value;
    }

    /**
     * Asserts if boolean is true
     *
     * @param string $message Diagnostic label attached to the assertion result
     * @return Result Assertion result carrying the check outcome and diagnostic
     * label
     */
    public function assertTrue(string $message = ""): Result
    {
        return new Result($this->value ? true : false, $message);
    }

    /**
     * Asserts if boolean is false
     *
     * @param string $message Diagnostic label attached to the assertion result
     * @return Result Assertion result carrying the check outcome and diagnostic
     * label
     */
    public function assertFalse(string $message = ""): Result
    {
        return new Result($this->value ? false : true, $message);
    }
}
