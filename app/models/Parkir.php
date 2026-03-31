<?php

class Parkir extends Database {

    public function getAllMasuk() {
        $sql = "
            SELECT 
                tb_transaksi.*, 
                tb_kendaraan.plat_nomer, 
                tb_area.nama_area
            FROM tb_transaksi
            JOIN tb_kendaraan 
                ON tb_transaksi.id_kendaraan = tb_kendaraan.id_kendaraan
            JOIN tb_area 
                ON tb_transaksi.id_area = tb_area.id_area
            WHERE tb_transaksi.status = 'MASUK'
            ORDER BY tb_transaksi.waktu_masuk DESC
        ";

        $result = $this->conn->query($sql);
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function store($data) {

        // 🔥 AMBIL id_tarif berdasarkan jenis kendaraan
        $sqlTarif = "
            SELECT tb_tarif.id_tarif
            FROM tb_kendaraan
            JOIN tb_tarif 
                ON tb_kendaraan.jeniss_kendaraan = tb_tarif.jenis_kendaraan
            WHERE tb_kendaraan.id_kendaraan = ?
            LIMIT 1
        ";

        $stmtTarif = $this->conn->prepare($sqlTarif);
        $stmtTarif->bind_param("i", $data['kendaraan']);
        $stmtTarif->execute();
        $tarif = $stmtTarif->get_result()->fetch_assoc();

        // kalau tarif tidak ditemukan, hentikan (biar tidak error FK)
        if (!$tarif) {
            die("ERROR: Data tarif tidak ditemukan! Cek tb_tarif.");
        }

        $id_tarif = $tarif['id_tarif'];

        // ✅ INSERT tb_transaksi (DITAMBAH id_tarif)
        $sql = "
            INSERT INTO tb_transaksi 
            (id_kendaraan, id_area, id_user, id_tarif, waktu_masuk, status) 
            VALUES (?, ?, ?, ?, NOW(), 'MASUK')
        ";

        $stmt = $this->conn->prepare($sql);

        $stmt->bind_param(
            "iiii",
            $data['kendaraan'],
            $data['area'],
            $data['user_id'],
            $id_tarif
        );

        return $stmt->execute();
    }

        public function cekJenisKendaraanDanArea($id_kendaraan, $id_area) {

         $sql = "
         SELECT 
            k.jeniss_kendaraan,
            a.jenis_area
          FROM tb_kendaraan k
          JOIN tb_area a ON a.id_area = ?
            WHERE k.id_kendaraan = ?
        ";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ii", $id_area, $id_kendaraan);
        $stmt->execute();
         $result = $stmt->get_result()->fetch_assoc();

         return $result;
    }

    // ✅ DATA PARKIR MOTOR
    public function getMotorMasuk() {
    return $this->conn->query("
        SELECT 
            p.id_parkir,
            p.waktu_masuk,
            p.status,
            k.plat_nomer,
            a.nama_area
        FROM tb_transaksi p
        JOIN tb_kendaraan k ON p.id_kendaraan = k.id_kendaraan
        JOIN tb_area a ON p.id_area = a.id_area
        WHERE p.status = 'MASUK'
        AND k.jeniss_kendaraan = 'Motor'
    ");
}

// ✅ DATA PARKIR MOBIL
    public function getMobilMasuk() {
        $sql = "
            SELECT 
                t.*, 
                k.plat_nomer,
                k.jeniss_kendaraan,
                a.nama_area
            FROM tb_transaksi t
            JOIN tb_kendaraan k ON t.id_kendaraan = k.id_kendaraan
            JOIN tb_area a ON t.id_area = a.id_area
            WHERE t.status = 'MASUK'
            AND k.jeniss_kendaraan = 'Mobil'
            ORDER BY t.waktu_masuk DESC
        ";

        $result = $this->conn->query($sql);
        return $result->fetch_all(MYSQLI_ASSOC);
    }

  public function keluar($id_parkir) {

    $sql = "
        SELECT p.*, t.tarif_jam
        FROM tb_transaksi p
        JOIN tb_tarif t ON p.id_tarif = t.id_tarif
        WHERE p.id_parkir = ?
    ";

    $stmt = $this->conn->prepare($sql);
    $stmt->bind_param("i", $id_parkir);
    $stmt->execute();
    $data = $stmt->get_result()->fetch_assoc();

    if (!$data) {
        die("Data parkir tidak ditemukan!");
    }

    // 🔥 PASTIKAN format waktu benar
    $masuk  = strtotime($data['waktu_masuk']);
    $keluar = time();

    // 🔥 CEGAH waktu minus
    if ($keluar < $masuk) {
        $keluar = $masuk;
    }

    // 🔥 hitung durasi jam (minimal 1 jam)
    $selisih = $keluar - $masuk;
    $durasi  = ceil($selisih / 3600);
    if ($durasi < 1) $durasi = 1;

    // 🔥 pastikan tarif angka
    $tarif = (int) $data['tarif_jam'];

    // 🔥 hitung biaya
    $biaya = $durasi * $tarif;

    $update = "
        UPDATE tb_transaksi 
        SET waktu_keluar = NOW(),
            durasi_jam = ?,
            biaya_total = ?,
            status = 'KELUAR'
        WHERE id_parkir = ?
    ";

    $stmt2 = $this->conn->prepare($update);
    $stmt2->bind_param("iii", $durasi, $biaya, $id_parkir);
    $stmt2->execute();
}



public function getStruk($id_parkir) {

    $sql = "
        SELECT p.*, k.plat_nomer, k.jeniss_kendaraan, a.nama_area
        FROM tb_transaksi p
        JOIN tb_kendaraan k ON p.id_kendaraan = k.id_kendaraan
        JOIN tb_area a ON p.id_area = a.id_area
        WHERE p.id_parkir = ?
    ";

    $stmt = $this->conn->prepare($sql);
    $stmt->bind_param("i", $id_parkir);
    $stmt->execute();

    return $stmt->get_result()->fetch_assoc();
}

public function getTotalPendapatan($tgl_awal = null, $tgl_akhir = null)
{
    $sql = "SELECT SUM(biaya_total) AS total FROM tb_transaksi 
            WHERE waktu_keluar IS NOT NULL";

    if ($tgl_awal && $tgl_akhir) {
        $sql .= " AND DATE(waktu_keluar) BETWEEN '$tgl_awal' AND '$tgl_akhir'";
    }

    $result = $this->conn->query($sql);
    return $result->fetch_assoc()['total'] ?? 0;
}

  
}
