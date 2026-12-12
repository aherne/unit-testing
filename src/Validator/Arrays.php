<?php

namespace Lucinda\UnitTest\Validator;

use Lucinda\UnitTest\Result;

/**
 * Defines series of assertions to check variables of type array
 */
class Arrays
{
    /**
     * Captured value evaluated by subsequent assertions
     *
     * @var array<mixed>
     */
    private array $value;

    /**
     * Constructs an array
     *
     * @param array<mixed> $value Captured value evaluated by subsequent
     * assertions
     */
    public function __construct(array $value)
    {
        $this->value = $value;
    }

    /**
     * Asserts if array is empty
     *
     * @param string $message Diagnostic label attached to the assertion result
     * @return Result Assertion result carrying the check outcome and diagnostic
     * label
     */
    public function assertEmpty(string $message = ""): Result
    {
        return new Result(empty($this->value), $message);
    }

    /**
     * Asserts if array is not empty
     *
     * @param string $message Diagnostic label attached to the assertion result
     * @return Result Assertion result carrying the check outcome and diagnostic
     * label
     */
    public function assertNotEmpty(string $message = ""): Result
    {
        return new Result(!empty($this->value), $message);
    }

    /**
     * Asserts if array equals one expected
     *
     * @param array<mixed> $expected Expected value compared with the captured
     * subject
     * @param string $message Diagnostic label attached to the assertion result
     * @return Result Assertion result carrying the check outcome and diagnostic
     * label
     */
    public function assertEquals(array $expected, string $message = ""): Result
    {
        return new Result($expected == $this->value, $message);
    }

    /**
     * Asserts if array does not equal one expected
     *
     * @param array<mixed> $expected Expected value compared with the captured
     * subject
     * @param string $message Diagnostic label attached to the assertion result
     * @return Result Assertion result carrying the check outcome and diagnostic
     * label
     */
    public function assertNotEquals(
        array $expected,
        string $message = ""
    ): Result {
        return new Result($expected != $this->value, $message);
    }

    /**
     * Asserts if array is identical with one expected
     *
     * @param array<mixed> $expected Expected value compared with the captured
     * subject
     * @param string $message Diagnostic label attached to the assertion result
     * @return Result Assertion result carrying the check outcome and diagnostic
     * label
     */
    public function assertIdentical(
        array $expected,
        string $message = ""
    ): Result {
        return new Result($expected === $this->value, $message);
    }

    /**
     * Asserts if array is not identical with one expected
     *
     * @param array<mixed> $expected Expected value compared with the captured
     * subject
     * @param string $message Diagnostic label attached to the assertion result
     * @return Result Assertion result carrying the check outcome and diagnostic
     * label
     */
    public function assertNotIdentical(
        array $expected,
        string $message = ""
    ): Result {
        return new Result($expected !== $this->value, $message);
    }

    /**
     * Asserts if array contains key
     *
     * @param mixed $key Lookup key used to select the stored entry
     * @param string $message Diagnostic label attached to the assertion result
     * @return Result Assertion result carrying the check outcome and diagnostic
     * label
     */
    public function assertContainsKey($key, string $message = ""): Result
    {
        return new Result(\array_key_exists($key, $this->value), $message);
    }

    /**
     * Asserts if array does not contain key
     *
     * @param mixed $key Lookup key used to select the stored entry
     * @param string $message Diagnostic label attached to the assertion result
     * @return Result Assertion result carrying the check outcome and diagnostic
     * label
     */
    public function assertNotContainsKey($key, string $message = ""): Result
    {
        return new Result(!\array_key_exists($key, $this->value), $message);
    }

    /**
     * Asserts if array contains value
     *
     * @param mixed $value Captured value evaluated by subsequent assertions
     * @param string $message Diagnostic label attached to the assertion result
     * @return Result Assertion result carrying the check outcome and diagnostic
     * label
     */
    public function assertContainsValue($value, string $message = ""): Result
    {
        return new Result(in_array($value, $this->value), $message);
    }

    /**
     * Asserts if array does not contain value
     *
     * @param mixed $value Captured value evaluated by subsequent assertions
     * @param string $message Diagnostic label attached to the assertion result
     * @return Result Assertion result carrying the check outcome and diagnostic
     * label
     */
    public function assertNotContainsValue($value, string $message = ""): Result
    {
        return new Result(!in_array($value, $this->value), $message);
    }

    /**
     * Asserts if array is of expected size
     *
     * @param int $count Expected collection element count or string byte length
     * @param string $message Diagnostic label attached to the assertion result
     * @return Result Assertion result carrying the check outcome and diagnostic
     * label
     */
    public function assertSize(int $count, string $message = ""): Result
    {
        return new Result(sizeof($this->value) == $count, $message);
    }

    /**
     * Asserts if array is not of expected size
     *
     * @param int $count Expected collection element count or string byte length
     * @param string $message Diagnostic label attached to the assertion result
     * @return Result Assertion result carrying the check outcome and diagnostic
     * label
     */
    public function assertNotSize(int $count, string $message = ""): Result
    {
        return new Result(sizeof($this->value) != $count, $message);
    }
}
