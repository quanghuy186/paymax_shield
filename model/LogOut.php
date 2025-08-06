<?php
class LogOut
{
    public $conn;

    public function __construct()
    {
        $db = new DB(SERVER_NAME, USERNAME, PASSWORD, DB_NAME);

        $this->conn = $db->connect();
        if (!$this->conn) {
            die("Database connection failed");
        }
    }

    public function logout()
    {
        session_destroy();
        setcookie('remember_me', '', time() - (86400 * 30), "/");
        header('Location: ?c=login');
        exit();
    }
}