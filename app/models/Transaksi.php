<?php

class Transaksi extends Database {

    public function parkirMasuk($data) {
        $stmt = $this->conn->prepare(
            "INSERT INTO tb_transaksi (plat_nomor, jenis_kendaraan, jam_masuk, status)
             VALUES (?,?,NOW(),'masuk')"
        );
        $stmt->bind_param("ss", $data['plat'], $data['jenis']);
        return $stmt->execute();
    }

    public function parkirKeluar($id) {

    // Ambil id kendaraan dari transaksi
    $stmt = $this->conn->prepare(
        "SELECT id_kendaraan FROM tb_transaksi WHERE id_transaksi = ?"
    );
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();

    if($row){

        $id_kendaraan = $row['id_kendaraan'];

        // update status transaksi
        $this->conn->query(
            "UPDATE tb_transaksi 
            SET jam_keluar=NOW(), status='keluar' 
            WHERE id_transaksi=$id"
        );

        // hapus kendaraan dari tabel kendaraan
        $stmt2 = $this->conn->prepare(
            "DELETE FROM tb_kendaraan WHERE id_kendaraan=?"
        );
        $stmt2->bind_param("i", $id_kendaraan);
        $stmt2->execute();
    }

}
    public function getAktif() {
        return $this->conn->query(
            "SELECT * FROM tb_transaksi WHERE status='masuk'"
        );
    }
}
