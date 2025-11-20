<?php
class DashboardController {

    public function index() {
        if (!isset($_SESSION['user'])) {
            header("Location: index.php");
            exit;
        }

        require_once "../app/Views/dashboard.php";
    }
}
