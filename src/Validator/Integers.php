<?php

namespace Lucinda\UnitTest\Validator;

use Lucinda\UnitTest\Result;

/**
 * Defines series of assertions to check variables of type integer
 */
class Integers
{
    /**
     * Captured value evaluated by subsequent assertions
     */
    private int $value;

    /**
     * Constructs a integer
     *
     * @param int $value Captured value evaluated by subsequent assertions
     */
    public function __construct(int $value)
    {
        $this->value = $value;
    }

    /**
     * Asserts if integer equals one expected
     *
     * @param int $expected Expected value compared with the captured subject
     * @param string $message Diagnostic label attached to the assertion result
     * @return Result Assertion result carrying the check outcome and diagnostic
     * label
     */
    public function assertEquals(int $expected, string $message = ""): Result
    {
        return new Result($expected == $this->value, $message);
    }

    /**
     * Asserts if integer is different from one expected
     *
     * @param int $expected Expected value compared with the captured subject
     * @param string $message Diagnostic label attached to the assertion result
     * @return Result Assertion result carrying the check outcome and diagnostic
     * label
     */
    public function assertNotEquals(int $expected, string $message = ""): Result
    {
        return new Result($expected != $this->value, $message);
    }

    /**
     * Asserts if integer is greater than one expected
     *
     * @param integer $expected Expected value compared with the captured
     * subject
     * @param string $message Diagnostic label attached to the assertion result
     * @return Result Assertion result carrying the check outcome and diagnostic
     * label
     */
    public function assertGreater(int $expected, string $message = ""): Result
    {
        return new Result($expected < $this->value, $message);
    }

    /**
     * Asserts if integer is greater or equals one expected
     *
     * @param integer $expected Expected value compared with the captured
     * subject
     * @param string $message Diagnostic label attached to the assertion result
     * @return Result Assertion result carrying the check outcome and diagnostic
     * label
     */
    public function assertGreaterEquals(
        int $expected,
        string $message = ""
    ): Result {
        return new Result($expected <= $this->value, $message);
    }

    /**
     * Asserts if integer is smaller than one expected
     *
     * @param integer $expected Expected value compared with the captured
     * subject
     * @param string $message Diagnostic label attached to the assertion result
     * @return Result Assertion result carrying the check outcome and diagnostic
     * label
     */
    public function assertSmaller(int $expected, string $message = ""): Result
    {
        return new Result($expected > $this->value, $message);
    }

    /**
     * Asserts if integer is smaller or equals one expected
     *
     * @param integer $expected Expected value compared with the captured
     * subject
     * @param string $message Diagnostic label attached to the assertion result
     * @return Result Assertion result carrying the check outcome and diagnostic
     * label
     */
    public function assertSmallerEquals(
        int $expected,
        string $message = ""
    ): Result {
        return new Result($expected >= $this->value, $message);
    }
}
