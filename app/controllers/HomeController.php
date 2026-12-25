<?php
class HomeController extends Controller {
    public function index(): void {
        $csrf = $_SESSION['csrf'];
        require ROOT . '/app/views/home.php';
    }
}
