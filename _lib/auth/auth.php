<?php
require_once __DIR__ . "/../repository/user.php";
class Authentication
{
    public $user;
    public $user_repository;

    public function __construct()
    {
        session_start();
        header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
        header("Cache-Control: post-check=0, pre-check=0", false);
        header("Pragma: no-cache");
        header("Expires: Sat, 01 Jan 2000 00:00:00 GMT");
        $this->user = $_SESSION["user"];
        $this->user_repository = new UserRepository();
    }

    public function login($username, $password)
    {

        $hashed_password = $this->user_repository->get_hashed_password($username);
        if (password_verify($password, mysqli_fetch_assoc($hashed_password)["password"])) {
            $_SESSION["user"] = $username;
            return true;
        }
        return false;
    }

    public function register($username, $password)
    {
        $hashed_password = password_hash($password, PASSWORD_ARGON2ID);

        if ($this->user_repository->add_user($username, $hashed_password)) {
            $this->login($username, $password);
            return true;
        }

        return false;
    }

    public function logout()
    {
        session_destroy();
    }
}

?>