<?php
require_once "../config/database.php";
require_once "../app/Models/User.php";

class AuthController {

    public function index() {
        require_once "../app/Views/login.php";
    }

    public function login() {
        $username = $_POST['username'];
        $password = $_POST['password'];

        $db = new Database();
        $model = new User($db);

        $user = $model->login($username, $password);

        if ($user) {
            $_SESSION['user'] = $user['username'];
            header("Location: index.php?c=dashboard");
        } else {
            echo "<script>alert('Login gagal');window.location='index.php';</script>";
        }
    }

    public function logout() {
        session_destroy();
        header("Location: index.php");
    }
}
