<?php

namespace Lucinda\UnitTest\Validator\URL;

use Lucinda\UnitTest\Result;

/**
 * Blueprint for validating results of URL execution
 */
interface ResultValidator
{
    /**
     * Validates results of URL execution into a Result object
     *
     * @param Response $response Captured HTTP response evaluated by the URL
     * assertions
     * @return Result Assertion result carrying the check outcome and diagnostic
     * label
     */
    public function validate(Response $response): Result;
}
