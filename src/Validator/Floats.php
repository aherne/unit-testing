<?php

namespace Lucinda\UnitTest\Validator;

use Lucinda\UnitTest\Result;

/**
 * Defines series of assertions to check variables of type float/double
 */
class Floats
{
    /**
     * Captured value evaluated by subsequent assertions
     */
    private float $value;

    /**
     * Constructs a float
     *
     * @param float $value Captured value evaluated by subsequent assertions
     */
    public function __construct(float $value)
    {
        $this->value = $value;
    }

    /**
     * Asserts if float equals one expected
     *
     * @param float $expected Expected value compared with the captured subject
     * @param string $message Diagnostic label attached to the assertion result
     * @return Result Assertion result carrying the check outcome and diagnostic
     * label
     */
    public function assertEquals(float $expected, string $message = ""): Result
    {
        return new Result($expected == $this->value, $message);
    }

    /**
     * Asserts if float is different from one expected
     *
     * @param float $expected Expected value compared with the captured subject
     * @param string $message Diagnostic label attached to the assertion result
     * @return Result Assertion result carrying the check outcome and diagnostic
     * label
     */
    public function assertNotEquals(
        float $expected,
        string $message = ""
    ): Result {
        return new Result($expected != $this->value, $message);
    }

    /**
     * Asserts if float is greater than one expected
     *
     * @param float $expected Expected value compared with the captured subject
     * @param string $message Diagnostic label attached to the assertion result
     * @return Result Assertion result carrying the check outcome and diagnostic
     * label
     */
    public function assertGreater(float $expected, string $message = ""): Result
    {
        return new Result($expected > $this->value, $message);
    }

    /**
     * Asserts if float is greater or equals one expected
     *
     * @param float $expected Expected value compared with the captured subject
     * @param string $message Diagnostic label attached to the assertion result
     * @return Result Assertion result carrying the check outcome and diagnostic
     * label
     */
    public function assertGreaterEquals(
        float $expected,
        string $message = ""
    ): Result {
        return new Result($expected >= $this->value, $message);
    }

    /**
     * Asserts if float is smaller than one expected
     *
     * @param float $expected Expected value compared with the captured subject
     * @param string $message Diagnostic label attached to the assertion result
     * @return Result Assertion result carrying the check outcome and diagnostic
     * label
     */
    public function assertSmaller(float $expected, string $message = ""): Result
    {
        return new Result($expected < $this->value, $message);
    }

    /**
     * Asserts if float is smaller or equals one expected
     *
     * @param float $expected Expected value compared with the captured subject
     * @param string $message Diagnostic label attached to the assertion result
     * @return Result Assertion result carrying the check outcome and diagnostic
     * label
     */
    public function assertSmallerEquals(
        float $expected,
        string $message = ""
    ): Result {
        return new Result($expected <= $this->value, $message);
    }
}
