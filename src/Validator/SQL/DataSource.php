<?php

namespace Lucinda\UnitTest\Validator\SQL;

/**
 * Encapsulates connection information to an SQL server
 */
class DataSource
{
    /**
     * Configured database driver identifier
     */
    private string $driverName;
    /**
     * Native driver options indexed by option constant
     *
     * @var array<int,int>
     */
    private array $driverOptions = [];
    /**
     * Server host name or address used for the connection
     */
    private string $host = "127.0.0.1";
    /**
     * Port used to connect to the server
     */
    private int $port;
    /**
     * User name supplied for authentication
     */
    private string $userName;
    /**
     * Secret used to authenticate the connection
     */
    private string $password;
    /**
     * Default database schema selected for the connection
     */
    private string $schema;
    /**
     * Character encoding used for the representation
     */
    private string $charset;

    /**
     * Sets database server driver name.
     *
     * @param string $driverName Configured database driver identifier
     */
    public function setDriverName(string $driverName): void
    {
        $this->driverName = $driverName;
    }
    /**
     * Gets database server vendor.
     *
     * @return string Configured database driver identifier
     */
    public function getDriverName(): string
    {
        return $this->driverName;
    }
    /**
     * Sets database server vendor PDO connection options
     *
     * @param array<int, int> $driverOptions Native driver options indexed by
     * option constant
     */
    public function setDriverOptions(array $driverOptions): void
    {
        $this->driverOptions = $driverOptions;
    }
    /**
     * Gets database server vendor PDO connection options
     *
     * @return array<int,int> Native driver options indexed by option constant
     */
    public function getDriverOptions(): array
    {
        return $this->driverOptions;
    }
    /**
     * Sets database server host name
     *
     * @param string $host Server host name or address used for the connection
     */
    public function setHost(string $host): void
    {
        $this->host = $host;
    }
    /**
     * Gets database server host name
     *
     * @return string Server host name or address used for the connection
     */
    public function getHost(): string
    {
        return $this->host;
    }
    /**
     * Sets database server port
     *
     * @param integer $port Port used to connect to the server
     */
    public function setPort(int $port): void
    {
        $this->port = $port;
    }
    /**
     * Gets database server port
     *
     * @return integer Port used to connect to the server
     */
    public function getPort(): int
    {
        return $this->port;
    }
    /**
     * Sets database server user name
     *
     * @param string $userName User name supplied for authentication
     */
    public function setUserName(string $userName): void
    {
        $this->userName = $userName;
    }
    /**
     * Gets database server user name
     *
     * @return string User name supplied for authentication
     */
    public function getUserName(): string
    {
        return $this->userName;
    }
    /**
     * Sets database server user password
     *
     * @param string $password Secret used to authenticate the connection
     */
    public function setPassword(string $password): void
    {
        $this->password = $password;
    }
    /**
     * Gets database server user password
     *
     * @return string Secret used to authenticate the connection
     */
    public function getPassword(): string
    {
        return $this->password;
    }
    /**
     * Sets database server default schema
     *
     * @param string $schema Default database schema selected for the connection
     */
    public function setSchema(string $schema): void
    {
        $this->schema = $schema;
    }
    /**
     * Gets database server default schema
     *
     * @return string Default database schema selected for the connection
     */
    public function getSchema(): string
    {
        return $this->schema;
    }
    /**
     * Sets database server default charset
     *
     * @param string $charset Character encoding used for the representation
     */
    public function setCharset(string $charset): void
    {
        $this->charset = $charset;
    }
    /**
     * Gets database server default charset.
     *
     * @return string Character encoding used for the representation
     */
    public function getCharset(): string
    {
        return $this->charset;
    }
}
