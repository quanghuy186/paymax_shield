<?php

class AccountController{
    public $model;
    public $domain;

    public function __construct()
    {
        $this->model = new Account();
        $this->domain = new Domain();
    }

    public function index() {
        $users = $this->model->all();
        include('views/home.php');
    }

    public function add() {
        $listAccounts = $this->model->listAccounts();

        include('views/admin/account/add.php');
    }

    public function delete(){
        $id = $_GET['id'];
        if($this->model->destroy($id)){
            header('Location: index.php?c=account&a=add');
        }
    }
    
    public function store() {
        $username = $_POST['username'];
        $email = $_POST['email'];
        $password = $_POST['password'];
        $cpassword = $_POST['cpassword'];
    
        if (empty($username) || empty($email) || empty($password) || empty($cpassword)) {
            $err = "Please fill in all fields.";
            header('Location: index.php?c=account&a=add&error=' . urlencode($err));
            exit();
        }
    
        if ($password !== $cpassword) {
            $err = "Password and Confirm Password do not match. Please try again.";
            header('Location: index.php?c=account&a=add&error=' . urlencode($err));
            exit();
        }
    
        $checkStmt = $this->model->conn->prepare("
            SELECT COUNT(*) as count 
            FROM accounts 
            WHERE email = :email OR username = :username
        ");
        $checkStmt->bindParam(':email', $email);
        $checkStmt->bindParam(':username', $username);
        $checkStmt->execute();
        $result = $checkStmt->fetch(PDO::FETCH_ASSOC);
        
        if ($result['count'] > 0) {
            $err = "Email or username already exists. Please try again with different credentials.";
            header('Location: index.php?c=account&a=add&error=' . urlencode($err));
            exit();
        }
        
        $stm = $this->model->conn->prepare("INSERT INTO accounts (username, email, password) VALUES (:username, :email, :password)");
        $stm->bindParam(':username', $username);
        $stm->bindParam(':email', $email);
        $stm->bindParam(':password', password_hash($password, PASSWORD_DEFAULT));
        
        if ($stm->execute()) {
            header("Location: index.php?c=home");
            exit();
        } else {
            $err = "There was an error registering the user. Please try again.";
            header('Location: index.php?c=account&a=add&error=' . urlencode($err));
            exit();
        }
    }
    
    
    
    public function changePass(){
        include('views/changepassword.php');
    }

    public function process_pass(){
        if(!empty($_POST['old_password'])){
            $rs = $this->model->changePassword();
            if($rs){
                header("Location: ?c=home");
            }else{
                include('views/changepassword.php');
            }
        }else{
            include('views/changepassword.php');
        }
    }

}