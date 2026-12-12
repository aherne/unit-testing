<?php

namespace Lucinda\UnitTest;

/**
 * Encapsulates results of a test round.
 */
class Result
{
    /**
     * Outcome or HTTP status selected for the response
     */
    private bool $status;
    /**
     * Diagnostic label attached to the assertion result
     */
    private string $message;

    /**
     * UnitTestResult constructor.
     *
     * @param boolean $status Validation status: normally a boolean (whether or
     * not it has passed)
     * @param string $message Validation message: normally failure payload that
     * goes along with not passing status
     */
    public function __construct(bool $status, string $message = "")
    {
        $this->status = $status;
        $this->message = $message;
    }

    /**
     * Gets validation status: normally a boolean (whether or not it has passed)
     *
     * @return boolean Outcome or HTTP status selected for the response
     */
    public function hasPassed(): bool
    {
        return $this->status;
    }

    /**
     * Gets validation message: normally failure payload that goes along with
     * not passing status
     *
     * @return string Diagnostic label attached to the assertion result
     */
    public function getMessage(): string
    {
        return $this->message;
    }
}
