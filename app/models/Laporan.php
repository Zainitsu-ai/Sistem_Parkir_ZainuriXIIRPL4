<?php

class Laporan extends Database {

    public function semua() {

        $sql = "
            SELECT 
                k.plat_nomer,
                k.jeniss_kendaraan,
                p.waktu_masuk,
                p.waktu_keluar,
                p.durasi_jam,
                p.biaya_total,
                a.nama_area
            FROM tb_transaksi p
            JOIN tb_kendaraan k ON p.id_kendaraan = k.id_kendaraan
            JOIN tb_area a ON p.id_area = a.id_area
            ORDER BY p.waktu_keluar DESC
        ";

        $result = $this->conn->query($sql);
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getLaporanByTanggal($tgl_awal = null, $tgl_akhir = null)
{
    $sql = "
        SELECT 
            k.plat_nomer,
            k.jeniss_kendaraan,
            a.nama_area,
            t.waktu_masuk,
            t.waktu_keluar,
            t.durasi_jam,
            t.biaya_total
        FROM tb_transaksi t
        JOIN tb_kendaraan k ON t.id_kendaraan = k.id_kendaraan
        JOIN tb_area a ON t.id_area = a.id_area
        WHERE t.waktu_keluar IS NOT NULL
    ";

    if ($tgl_awal && $tgl_akhir) {
        $sql .= " AND DATE(t.waktu_keluar) BETWEEN '$tgl_awal' AND '$tgl_akhir'";
    }

    $sql .= " ORDER BY t.waktu_keluar DESC";

    return $this->conn->query($sql);
}

public function getTotalPendapatan($tgl_awal = null, $tgl_akhir = null)
{
    $sql = "SELECT SUM(biaya_total) as total FROM tb_transaksi 
            WHERE waktu_keluar IS NOT NULL";

    if ($tgl_awal && $tgl_akhir) {
        $sql .= " AND DATE(waktu_keluar) BETWEEN '$tgl_awal' AND '$tgl_akhir'";
    }

    $result = $this->conn->query($sql);
    $row = $result->fetch_assoc();

    return $row['total'] ?? 0;
}


}
