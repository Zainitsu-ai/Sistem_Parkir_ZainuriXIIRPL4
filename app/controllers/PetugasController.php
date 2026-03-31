<?php

class PetugasController extends Controller {

    public function index() {
        $data['motor'] = $this->model('Parkir')->getMotorMasuk();
        $data['mobil'] = $this->model('Parkir')->getMobilMasuk();
        $this->view('petugas/dashboard', $data);
    }


    // ===============================
    // FORM PARKIR MASUK
    // ===============================
    public function masuk() {

        $data['kendaraan'] = $this->model('Kendaraan')->getAll();

        // 🔥 ambil area + sisa kapasitas
        $areaModel = $this->model('Area');
        $data['area'] = $areaModel->getAll()->fetch_all(MYSQLI_ASSOC);

        $this->view('petugas/masuk', $data);
    }


    // ===============================
    // SIMPAN PARKIR MASUK
    // ===============================
    public function storeMasuk() {

        if (empty($_POST['id_kendaraan']) || empty($_POST['id_area'])) {
            die("ERROR: Data kendaraan atau area kosong!");
        }

        $areaModel = $this->model('Area');
        $areas = $areaModel->getAll()->fetch_all(MYSQLI_ASSOC);

        $areaDipilih = null;

        foreach ($areas as $area) {
            if ($area['id_area'] == $_POST['id_area']) {
                $areaDipilih = $area;
                break;
            }
        }

        if (!$areaDipilih) {
            die("Area tidak ditemukan!");
        }

        // 🔥 VALIDASI AREA PENUH
        if ($areaDipilih['sisa_kapasitas'] <= 0) {
            die("Area sudah penuh!");
        }

        $data = [
            'kendaraan' => $_POST['id_kendaraan'],
            'area'      => $_POST['id_area'],
            'user_id'   => 1
        ];

        $this->model('Parkir')->store($data);

        header("Location: " . BASE_URL . "/index.php?url=PetugasController");
        exit;
    }


    // ===============================
    // KELUAR PARKIR
    // ===============================
    public function keluar($id_parkir) {

        if (!$id_parkir) {
            die("ID parkir tidak ditemukan!");
        }

        $this->model('Parkir')->keluar($id_parkir);

        header("Location: " . BASE_URL . "/index.php?url=PetugasController/struk/" . $id_parkir);
        exit;
    }


    // ===============================
    // CETAK STRUK
    // ===============================
    public function struk($id_parkir) {
        $data['struk'] = $this->model('Parkir')->getStruk($id_parkir);
        $this->view('petugas/struk', $data);
    }

}
