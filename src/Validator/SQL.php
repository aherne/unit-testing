<?php

namespace Lucinda\UnitTest\Validator;

use Lucinda\UnitTest\Exceptions\Exception;
use Lucinda\UnitTest\Result;
use Lucinda\UnitTest\Validator\SQL\ResultValidator;
use Lucinda\UnitTest\Validator\SQL\DataSource;

/**
 * Defines a UNIT TEST pattern for SQL testing.
 */
class SQL
{
    /**
     * Connection settings used by the SQL assertions
     */
    private static ?DataSource $dataSource;
    /**
     * Migration implementation whose up or down operation is executed
     */
    private static ?SQL $instance;

    /**
     * PDO connection used for statement execution
     */
    private ?\PDO $pdo;

    /**
     * Sets data source to be used by SQL instances later on
     *
     * @param DataSource $dataSource Connection settings used by the SQL
     * assertions
     */
    public static function setDataSource(DataSource $dataSource): void
    {
        self::$dataSource = $dataSource;
    }

    /**
     * Singleton opening a single connection
     *
     * @throws Exception If test configuration, discovery or execution cannot
     * complete
     * @return SQL Migration implementation whose up or down operation is
     * executed
     */
    public static function getInstance(): SQL
    {
        if (!self::$dataSource) {
            throw new Exception("Data source not configured!");
        }
        if (!self::$instance) {
            self::$instance = new SQL();
        }
        return self::$instance;
    }


    /**
     * Connects to database based on information in DataSource using PDO then
     * starts a transaction
     */
    private function __construct()
    {
        $dataSource = self::$dataSource;
        $settings = ":host=" . $dataSource->getHost();
        if ($dataSource->getPort()) {
            $settings .= ";port=" . $dataSource->getPort();
        }
        if ($dataSource->getSchema()) {
            $settings .= ";dbname=" . $dataSource->getSchema();
        }
        if ($dataSource->getCharset()) {
            $settings .= ";charset=" . $dataSource->getCharset();
        }
        $this->pdo = new \PDO(
            $dataSource->getDriverName() . $settings,
            $dataSource->getUserName(),
            $dataSource->getPassword(),
            $dataSource->getDriverOptions()
        );
        $this->pdo->setAttribute(\PDO::ATTR_ERRMODE, \PDO::ERRMODE_EXCEPTION);
        $this->pdo->beginTransaction();
    }

    /**
     * Executes query and applies user defined validator to results.
     *
     * @param string $query SQL statement associated with the operation or
     * failure
     * @param ResultValidator $validator Algorithm to validate SQL execution
     * results.
     * @return Result Assertion result carrying the check outcome and diagnostic
     * label
     */
    public function assertStatement(
        string $query,
        ResultValidator $validator
    ): Result {
        try {
            return $validator->validate($this->pdo->query($query));
        } catch (\Exception $e) {
            return new Result(false, $e->getMessage());
        }
    }

    /**
     * Executes query and applies user defined validator to results.
     *
     * @param string $query SQL statement associated with the operation or
     * failure
     * @param array<string, string> $boundParameters Values bound to the
     * prepared statement
     * @param ResultValidator $validator Algorithm to validate SQL execution
     * results.
     * @return Result Assertion result carrying the check outcome and diagnostic
     * label
     */
    public function assertPreparedStatement(
        string $query,
        array $boundParameters,
        ResultValidator $validator
    ): Result {
        try {
            $statement = $this->pdo->prepare($query);
            $statement->execute($boundParameters);
            return $validator->validate($statement);
        } catch (\Exception $e) {
            return new Result(false, $e->getMessage());
        }
    }

    /**
     * Automatically rolls back transaction and closes connection when script
     * ends
     */
    public function __destruct()
    {
        $this->pdo->rollBack();
        $this->pdo = null;
    }
}
