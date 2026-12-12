<?php

namespace Lucinda\UnitTest;

use Lucinda\UnitTest\Runner\UnitTest;

/**
 * Runs unit tests programmatically and displays a JSON in response
 */
class JsonController extends Controller
{
    /**
     * Displays results of unit tests
     *
     * @param UnitTest[] $results Executed test methods and their assertion
     * results, in discovery order
     */
    protected function handle(array $results): void
    {
        $payload = [];
        foreach ($results as $unitTest) {
            $payload[] = [
                "class" => $unitTest->className,
                "method" => $unitTest->methodName,
                "passed" => $unitTest->result->hasPassed(),
                "message" => $unitTest->result->getMessage()
            ];
        }
        echo json_encode($payload);
    }
}
