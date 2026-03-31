<?php
if (!session_id()) session_start();

class Auth {

    public static function check() {
        if (!isset($_SESSION['user'])) {
            header("Location: " . BASE_URL);
            exit;
        }
    }

    public static function role($role) {
        self::check();
        if ($_SESSION['user']['role'] !== $role) {
            die("Akses ditolak");
        }
    }
}
