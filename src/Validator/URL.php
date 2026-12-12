<?php

namespace Lucinda\UnitTest\Validator;

use Lucinda\UnitTest\Result;
use Lucinda\UnitTest\Validator\URL\Request;
use Lucinda\UnitTest\Validator\URL\Response;
use Lucinda\UnitTest\Validator\URL\ResultValidator;
use Lucinda\UnitTest\Validator\URL\DataSource;

/**
 * Defines a UNIT TEST pattern for URL testing.
 */
class URL
{
    /**
     * Captured HTTP response evaluated by the URL assertions
     */
    private Response $response;

    /**
     * Generates a request to an URL based on criteria.
     *
     * @param DataSource $dataSource Connection settings used by the SQL
     * assertions
     * @throws \Lucinda\UnitTest\Exceptions\Exception If test configuration,
     * discovery or execution cannot complete
     */
    public function __construct(DataSource $dataSource)
    {
        $request = new Request($dataSource);
        $this->response = $request->getResponse();
    }

    /**
     * Validates Response based on user defined algorithm.
     *
     * @param ResultValidator $validator Assertion operation evaluated against
     * the captured URL response
     * @return \Lucinda\UnitTest\Result Assertion result carrying the check
     * outcome and diagnostic label
     */
    public function assert(ResultValidator $validator): Result
    {
        return $validator->validate($this->response);
    }
}
