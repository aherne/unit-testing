<?php

namespace Lucinda\UnitTest\Validator\SQL;

use Lucinda\UnitTest\Result;

/**
 * Blueprint for validating SQL query results
 */
interface ResultValidator
{
    /**
     * Validates results of an SQL query execution into a Result object
     *
     * @param \PDOStatement $statementResults Executed SQL results inspected by
     * the assertion
     * @return Result Assertion result carrying the check outcome and diagnostic
     * label
     */
    public function validate(\PDOStatement $statementResults): Result;
}
