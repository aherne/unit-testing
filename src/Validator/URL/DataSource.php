<?php

namespace Lucinda\UnitTest\Validator\URL;

use Lucinda\UnitTest\Exceptions\Exception;

/**
 * Encapsulates information to use in connecting to an URL
 */
class DataSource
{
    /**
     * Resource URL used for the outgoing request
     */
    private string $url;
    /**
     * HTTP method used to validate the route or cache policy
     */
    private string $requestMethod = "GET";
    /**
     * Input parameters captured from the current request
     *
     * @var array<string,mixed>
     */
    private array $requestParameters = [];
    /**
     * Incoming HTTP headers indexed by header name
     *
     * @var string[]
     */
    private array $requestHeaders = [];

    /**
     * Sets url to connect to
     *
     * @param string $url Resource URL used for the outgoing request
     */
    public function __construct(string $url)
    {
        $this->url = $url;
    }

    /**
     * Gets url to connect to
     *
     * @return string Resource URL used for the outgoing request
     */
    public function getURL(): string
    {
        return $this->url;
    }

    /**
     * Sets HTTP request method to use in connection
     *
     * @param string $requestMethod HTTP method used to validate the route or
     * cache policy
     * @throws Exception If test configuration, discovery or execution cannot
     * complete
     */
    public function setRequestMethod(string $requestMethod): void
    {
        if (
            !in_array(
                $requestMethod,
                ["GET","POST","PUT","HEAD","DELETE","PATCH","OPTIONS"]
            )
        ) {
            throw new Exception("Invalid request method: " . $requestMethod);
        }
        $this->requestMethod = $requestMethod;
    }

    /**
     * Gets HTTP request method to use in connection
     *
     * @return string HTTP method used to validate the route or cache policy
     */
    public function getRequestMethod(): string
    {
        return $this->requestMethod;
    }

    /**
     * Adds a request parameter by name and value
     *
     * @param string $name Name identifying the selected entry
     * @param mixed $value Captured value evaluated by subsequent assertions
     */
    public function addRequestParameter(string $name, mixed $value): void
    {
        $this->requestParameters[$name] = $value;
    }

    /**
     * Gets all request parameters added
     *
     * @return array<string, mixed> Input parameters captured from the current
     * request
     */
    public function getRequestParameters(): array
    {
        return $this->requestParameters;
    }

    /**
     * Adds a request header by name and value
     *
     * @param string $name Name identifying the selected entry
     * @param string $value Captured value evaluated by subsequent assertions
     */
    public function addRequestHeader(string $name, string $value): void
    {
        $this->requestHeaders[] = $name . ": " . $value;
    }

    /**
     * Gets all request headers added
     *
     * @return array<string,string> Incoming HTTP headers indexed by header name
     */
    public function getRequestHeaders(): array
    {
        return $this->requestHeaders;
    }
}
