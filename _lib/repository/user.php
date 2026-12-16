<?php
    require_once __DIR__ . "/../wrapper/db.php";

    class UserRepository {
        private $database;

        public function __construct() {
            $this->database = new Database();
            $this->database->ensure_connection();
        }

        public function get_hashed_password($username) {
            $query = "SELECT password FROM users WHERE username = '$username'";
            
            return $this->database->executeQuery($query);
        }

        public function add_user($username, $password) {
            $query = "INSERT INTO users (username, password) VALUES ('$username', '$password')";

            return $this->database->executeQuery($query);
        }
    }

?>