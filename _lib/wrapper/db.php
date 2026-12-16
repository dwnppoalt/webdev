<?php
class Database
{
    public $connection;
    public $host = '127.0.0.1';
    public $user = 'db_manager';
    public $pass = '38m4y/QM3oH<';
    public $db = 'webdev';

    public function __construct() {
        $this->ensure_connection();
    }

    public function ensure_connection()
    {
        $this->connection = mysqli_connect(
            $this->host,
            $this->user,
            $this->pass,
            $this->db
        );

        if (!$this->connection) {
            throw new Exception("Connection failed.");
        }

    }

    public function executeQuery($query)
    {
        try {
            return mysqli_query($this->connection, $query);
        } catch (mysqli_sql_exception $e) {
            die("MySQL Error: " . $e->getMessage() . "<br>Query: " . $query);
        }
    }

    public function get_last_insert_id()
    {
        return $this->connection->insert_id;
    }

    
}