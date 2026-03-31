<?php

class Area extends Database {

    public function getAll()
{
    $sql = "
        SELECT 
            a.id_area,
            a.nama_area,
            a.kapasitas,
            a.keterangan,
            a.kapasitas - COUNT(t.id_area) AS sisa_kapasitas
        FROM tb_area a
        LEFT JOIN tb_transaksi t 
            ON a.id_area = t.id_area 
            AND t.waktu_keluar IS NULL
        GROUP BY a.id_area
    ";

    return $this->conn->query($sql);
}


    public function store($data) {
        $stmt = $this->conn->prepare(
            "INSERT INTO tb_area (nama_area, kapasitas, keterangan)
             VALUES (?,?,?)"
        );
        $stmt->bind_param(
            "sis",
            $data['nama'],
            $data['kapasitas'],
            $data['keterangan']
        );
        return $stmt->execute();
    }

    public function delete($id) {
        return $this->conn->query(
            "DELETE FROM tb_area WHERE id_area=$id"
        );
    }
}
