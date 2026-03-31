<?php

class Kendaraan extends Database {

    public function getAll() {
        $sql = "SELECT * FROM tb_kendaraan";
        $result = $this->conn->query($sql);
        return $result->fetch_all(MYSQLI_ASSOC);
    }

   public function store($data) {
    $stmt = $this->conn->prepare(
        "INSERT INTO tb_kendaraan (plat_nomer, jeniss_kendaraan, warna, pemilik)
         VALUES (?, ?, ?, ?)"
    );

    $stmt->bind_param(
        "ssss",
        $data['plat'],
        $data['jenis'],
        $data['warna'],
        $data['pemilik']
    );

    return $stmt->execute();
}


   public function delete($id) {

    // 1️⃣ Hapus transaksi yang terkait kendaraan
    $stmt1 = $this->conn->prepare("DELETE FROM tb_transaksi WHERE id_kendaraan = ?");
    $stmt1->bind_param("i", $id);
    $stmt1->execute();

    // 2️⃣ Hapus kendaraan
    $stmt2 = $this->conn->prepare("DELETE FROM tb_kendaraan WHERE id_kendaraan = ?");
    $stmt2->bind_param("i", $id);
    
    return $stmt2->execute();
}


}
