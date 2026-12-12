<?php

namespace Lucinda\UnitTest\Validator;

use Lucinda\UnitTest\Result;

/**
 * Defines series of assertions to check variables of type string
 */
class Strings
{
    /**
     * Captured value evaluated by subsequent assertions
     */
    private string $value;

    /**
     * Constructs a string
     *
     * @param string $value Captured value evaluated by subsequent assertions
     */
    public function __construct(string $value)
    {
        $this->value = $value;
    }

    /**
     * Asserts if string is empty
     *
     * @param string $message Diagnostic label attached to the assertion result
     * @return Result Assertion result carrying the check outcome and diagnostic
     * label
     */
    public function assertEmpty(string $message = ""): Result
    {
        return new Result(($this->value ? false : true), $message);
    }

    /**
     * Asserts if string is not empty
     *
     * @param string $message Diagnostic label attached to the assertion result
     * @return Result Assertion result carrying the check outcome and diagnostic
     * label
     */
    public function assertNotEmpty(string $message = ""): Result
    {
        return new Result(($this->value ? true : false), $message);
    }

    /**
     * Asserts if string equals expected
     *
     * @param string $expected Expected value compared with the captured subject
     * @param string $message Diagnostic label attached to the assertion result
     * @return Result Assertion result carrying the check outcome and diagnostic
     * label
     */
    public function assertEquals(string $expected, string $message = ""): Result
    {
        return new Result($expected == $this->value, $message);
    }

    /**
     * Asserts if string is different from expected
     *
     * @param string $expected Expected value compared with the captured subject
     * @param string $message Diagnostic label attached to the assertion result
     * @return Result Assertion result carrying the check outcome and diagnostic
     * label
     */
    public function assertNotEquals(
        string $expected,
        string $message = ""
    ): Result {
        return new Result($expected != $this->value, $message);
    }

    /**
     * Asserts if string contains expected
     *
     * @param string $expected Expected value compared with the captured subject
     * @param string $message Diagnostic label attached to the assertion result
     * @return Result Assertion result carrying the check outcome and diagnostic
     * label
     */
    public function assertContains(
        string $expected,
        string $message = ""
    ): Result {
        return new Result(strpos($this->value, $expected) !== false, $message);
    }

    /**
     * Asserts if string doesn't contain expected
     *
     * @param string $expected Expected value compared with the captured subject
     * @param string $message Diagnostic label attached to the assertion result
     * @return Result Assertion result carrying the check outcome and diagnostic
     * label
     */
    public function assertNotContains(
        string $expected,
        string $message = ""
    ): Result {
        return new Result(strpos($this->value, $expected) === false, $message);
    }

    /**
     * Asserts if string is of expected size
     *
     * @param int $count Expected collection element count or string byte length
     * @param string $message Diagnostic label attached to the assertion result
     * @return Result Assertion result carrying the check outcome and diagnostic
     * label
     */
    public function assertSize(int $count, string $message = ""): Result
    {
        return new Result(strlen($this->value) == $count, $message);
    }

    /**
     * Asserts if string is not of expected size
     *
     * @param int $count Expected collection element count or string byte length
     * @param string $message Diagnostic label attached to the assertion result
     * @return Result Assertion result carrying the check outcome and diagnostic
     * label
     */
    public function assertNotSize(int $count, string $message = ""): Result
    {
        return new Result(strlen($this->value) != $count, $message);
    }
}
