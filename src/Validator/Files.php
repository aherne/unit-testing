<?php

namespace Lucinda\UnitTest\Validator;

use Lucinda\UnitTest\Result;

/**
 * Asserts filesystem state or file contents without modifying the inspected
 * path
 */
class Files
{
    /**
     * Filesystem path retained for existence, size and content assertions
     */
    private string $path;

    /**
     * Captures the filesystem path inspected by subsequent assertions
     *
     * @param string $path Filesystem path retained for existence, size and
     * content assertions
     */
    public function __construct(string $path)
    {
        $this->path = $path;
    }

    /**
     * Asserts if file exists
     *
     * @param string $message Diagnostic label attached to the assertion result
     * @return Result Assertion result carrying the check outcome and diagnostic
     * label
     */
    public function assertExists(string $message = ""): Result
    {
        return new Result(file_exists($this->path), $message);
    }

    /**
     * Asserts if file not exists
     *
     * @param string $message Diagnostic label attached to the assertion result
     * @return Result Assertion result carrying the check outcome and diagnostic
     * label
     */
    public function assertNotExists(string $message = ""): Result
    {
        return new Result(!file_exists($this->path), $message);
    }

    /**
     * Asserts if file content equals expected string
     *
     * @param string $expected Expected value compared with the captured subject
     * @param string $message Diagnostic label attached to the assertion result
     * @return Result Assertion result carrying the check outcome and diagnostic
     * label
     */
    public function assertEquals(string $expected, string $message = ""): Result
    {
        return new Result(
            file_get_contents($this->path) == $expected,
            $message
        );
    }

    /**
     * Asserts if file content doesn't equal expected string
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
        return new Result(
            file_get_contents($this->path) != $expected,
            $message
        );
    }

    /**
     * Asserts if file contains expected string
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
        return new Result(
            str_contains(file_get_contents($this->path), $expected),
            $message
        );
    }

    /**
     * Asserts if file doesn't contain expected string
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
        return new Result(
            !str_contains(file_get_contents($this->path), $expected),
            $message
        );
    }

    /**
     * Asserts if file is of expected size
     *
     * @param int $size Expected size measured in bytes
     * @param string $message Diagnostic label attached to the assertion result
     * @return Result Assertion result carrying the check outcome and diagnostic
     * label
     */
    public function assertSize(int $size, string $message = ""): Result
    {
        return new Result(filesize($this->path) == $size, $message);
    }

    /**
     * Asserts if file is not of expected size
     *
     * @param int $size Expected size measured in bytes
     * @param string $message Diagnostic label attached to the assertion result
     * @return Result Assertion result carrying the check outcome and diagnostic
     * label
     */
    public function assertNotSize(int $size, string $message = ""): Result
    {
        return new Result(filesize($this->path) != $size, $message);
    }
}
