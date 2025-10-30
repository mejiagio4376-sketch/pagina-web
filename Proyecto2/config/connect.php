<?php

class Database
{
    private static ?Database $instance = null;
    private \PDO $pdo;
    private function __construct(array $config)
    {
        $dns = "mysql:host={$config['db_host']};port={$config['db_port']};dbname={$config['db_name']};charset=utf8mb4";
        $options = [
            // configuracion de la abase de datos.
            // => Array asociativo.
            \PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION,
            \PDO::ATTR_DEFAULT_FETCH_MODE => \PDO::FETCH_ASSOC,
            \PDO::ATTR_EMULATE_PREPARES => false,
        ];

        $this->pdo = new \PDO($dns, $config['db_user'], $config['db_pass'], $options);
    }


    public static function getInstance(array $config): Database
    {
        if (self::$instance === null) {
            self::$instance = new Database($config);
        }
        return self::$instance;
    }
    public function getConnection(): \PDO
    {
        return $this->pdo;
    }
}
