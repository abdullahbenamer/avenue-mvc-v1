<?php
declare(strict_types=1);

/** Central PDO connection manager. */
final class Database
{
    private static ?PDO $connection = null;

    private function __construct() {}

    public static function connection(): PDO
    {
        if (self::$connection instanceof PDO) {
            return self::$connection;
        }

        $config = require CONFIG_PATH . '/database.php';

        $host = (string) ($config['host'] ?? '127.0.0.1');
        $port = (string) ($config['port'] ?? '3306');
        $name = (string) ($config['database'] ?? 'training_center');
        $charset = (string) ($config['charset'] ?? 'utf8mb4');
        $user = (string) ($config['username'] ?? '');
        $password = (string) ($config['password'] ?? '');

        $dsn = "mysql:host={$host};port={$port};dbname={$name};charset={$charset}";

        self::$connection = new PDO($dsn, $user, $password, [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
            PDO::ATTR_STRINGIFY_FETCHES  => false,
        ]);

        return self::$connection;
    }

    /** Execute a unit of work atomically; roll back if it fails. */
    public static function transaction(callable $callback): mixed
    {
        $pdo = self::connection();
        $pdo->beginTransaction();

        try {
            $result = $callback($pdo);
            $pdo->commit();
            return $result;
        } catch (Throwable $exception) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $exception;
        }
    }

    public static function disconnect(): void
    {
        self::$connection = null;
    }
}
