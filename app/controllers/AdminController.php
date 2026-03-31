<?php

class AdminController extends Controller {

    public function __construct() {
        Auth::role('admin');
    }

    public function index() {
        $this->view('admin/dashboard');
    }

    // ================= USER =================
    public function user() {
        $data['users'] = $this->model('User')->getAll();
        $this->view('admin/user/index', $data);
    }

    public function storeUser() {
        $this->model('User')->store($_POST);
        header("Location: " . BASE_URL . "/index.php?url=AdminController/user");
    }

    public function deleteUser($id) {
        $this->model('User')->delete($id);
        header("Location: " . BASE_URL . "/index.php?url=AdminController/user");
    }

    // ================= TARIF =================
    public function tarif() {
        $data['tarif'] = $this->model('Tarif')->getAll();
        $this->view('admin/tarif/index', $data);
}

    public function storeTarif() {
        $this->model('Tarif')->store($_POST);
        header("Location: " . BASE_URL . "/index.php?url=AdminController/tarif");
}

    public function deleteTarif($id) {
        $this->model('Tarif')->delete($id);
     header("Location: " . BASE_URL . "/index.php?url=AdminController/tarif");
    }

    // ================= AREA PARKIR =================
    public function area() {
        $data['area'] = $this->model('Area')->getAll();
        $this->view('admin/area/index', $data);
}

    public function storeArea() {
        $this->model('Area')->store($_POST);
        header("Location: " . BASE_URL . "/index.php?url=AdminController/area");
}

    public function deleteArea($id) {
        $this->model('Area')->delete($id);
     header("Location: " . BASE_URL . "/index.php?url=AdminController/area");
    }

    // ================= KENDARAAN =================
    public function kendaraan() {
        $data['kendaraan'] = $this->model('Kendaraan')->getAll();
        $this->view('admin/kendaraan/index', $data);
}

    public function storeKendaraan() {
        $this->model('Kendaraan')->store($_POST);
        header("Location: " . BASE_URL . "/index.php?url=AdminController/kendaraan");
}

    public function deleteKendaraan($id) {
        $this->model('Kendaraan')->delete($id);
        header("Location: " . BASE_URL . "/index.php?url=AdminController/kendaraan");
    }
}
