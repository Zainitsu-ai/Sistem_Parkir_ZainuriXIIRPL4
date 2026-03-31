<?php

class AuthController extends Controller {

    public function index() {
        $this->view('auth/login');
    }

    public function login() {
        $username = $_POST['username'];
        $password = $_POST['password'];

        $user = $this->model('User')->login($username, $password);

        if ($user && password_verify($password, $user['password'])) {

            $_SESSION['user'] = [
                'id'   => $user['id_user'],
                'nama' => $user['nama_lengkap'],
                'role' => $user['role']
            ];

            // redirect berdasarkan role
            if ($user['role'] == 'admin') {
                header("Location: " . BASE_URL . "/AdminController");
            } elseif ($user['role'] == 'petugas') {
                header("Location: " . BASE_URL . "/PetugasController");
            } else {
                header("Location: " . BASE_URL . "/OwnerController");
            }

        } else {
            $_SESSION['error'] = "Login gagal";
            header("Location: " . BASE_URL);
        }
    }  

    public function logout() {
        session_destroy();
        header("Location: " . BASE_URL);
    }
}
