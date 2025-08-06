<?php
class Login
{
    public $conn;

    public function __construct()
    {
        $db = new DB(SERVER_NAME, USERNAME, PASSWORD, DB_NAME);

        $this->conn = $db->connect();
        if (!$this->conn) {
            die("Database connection failed");
        }
        if (isset($_COOKIE['remember_me'])) {
            $this->loginWithToken($_COOKIE['remember_me']);
        }
    }
    public function loginWithToken($token)
    {
        $sql = "SELECT * FROM accounts WHERE token = :token LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':token', $token);
        $stmt->execute();
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user) {
            $_SESSION['name'] = $user['username'];
            $_SESSION['user_id'] = $user['id'];

            // $newToken = bin2hex(random_bytes(16));
            // $this->saveUserToken($user['username'], $newToken);
            // setcookie('remember_me', $newToken, time() + (86400 * 30), "/");
            header("Location: ?c=home&a=index");
            exit();
        }
    }
    public function login()
    {

        if(SETTING_CAPTCHA == 1){
            if (!isset($_POST['g-recaptcha-response'])) {
                return;
            }
            $recaptcha_secret = SECRET_KEY_CAPTCHA;
            $recaptcha_response = $_POST['g-recaptcha-response'];
    
            $response = file_get_contents("https://www.google.com/recaptcha/api/siteverify?secret=" . $recaptcha_secret . "&response=" . $recaptcha_response);
            $responseKeys = json_decode($response, true);
    
            if (!$responseKeys['success']) {
                echo "<span class='text-danger'>CAPTCHA verification failed. Please try again.</span>";
    
                return;
            }
        }
        $username =  isset($_POST['fullName']) ? htmlspecialchars(trim($_POST['fullName'])) : "";
        $password = isset($_POST['password']) ? htmlspecialchars(trim($_POST['password'])) : "";

        $stmt = $this->conn->prepare("SELECT * FROM accounts WHERE username = :username");
        $stmt->bindParam(':username', $username);
        $stmt->execute();
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$user) {
            return;
        }

        if (password_verify($password, $user['password'])) {
            $_SESSION['name'] = $user['username'];
            $_SESSION['user_id'] = $user['id'];

            if (isset($_POST['remember_me'])) {
                $token = bin2hex(random_bytes(16));
                $this->saveUserToken($user['username'], $token);
                setcookie('remember_me', $token, time() + (86400 * 30), "/");
            }
            $stmt = $this->conn->prepare("INSERT INTO user_login_log (user_id, username, login_time, login_ip) VALUES (:user_id, :username, NOW(), :login_ip)");
            $stmt->bindParam(':user_id', $user['id']);
            $stmt->bindParam(':username', $user['username']);
            $stmt->bindParam(':login_ip', $_SERVER['REMOTE_ADDR']);
            $stmt->execute();

            header("Location: ?c=home&a=index");
            exit();
        } else {
            echo "<span class='text-danger'> Invalid username or password. </span>";
        }
    }
    public function changePassword() {}
    public function saveUserToken($username, $token)
    {
        $sql = "UPDATE accounts SET token = :token WHERE username = :username";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':token', $token);
        $stmt->bindParam(':username', $username);
        $stmt->execute();
    }
}