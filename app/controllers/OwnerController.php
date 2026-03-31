<?php

class OwnerController extends Controller {

    public function __construct() {
        Auth::role('owner');
    }

   public function index() {
    $laporanModel = $this->model('Laporan');

    $data['laporan'] = $laporanModel->semua();
    $data['total_pendapatan'] = $laporanModel->getTotalPendapatan();

    $this->view('owner/dashboard', $data);
}

    

  public function laporan()
{
    $tgl_awal  = $_GET['tgl_awal'] ?? null;
    $tgl_akhir = $_GET['tgl_akhir'] ?? null;

    $laporanModel = $this->model('Laporan');

    $data['laporan'] = $laporanModel
                        ->getLaporanByTanggal($tgl_awal, $tgl_akhir)
                        ->fetch_all(MYSQLI_ASSOC);

    $data['total_pendapatan'] = $laporanModel
                                ->getTotalPendapatan($tgl_awal, $tgl_akhir);

    $this->view('owner/dashboard', $data);
}




    
}
