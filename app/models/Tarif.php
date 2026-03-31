<?php

class Tarif extends Database {

    public function getAll() {
        return $this->conn->query("SELECT * FROM tb_tarif");
    }

    public function store($data) {
        $stmt = $this->conn->prepare(
            "INSERT INTO tb_tarif (jenis_kendaraan, tarif_jam)
             VALUES (?, ?)"
        );
        $stmt->bind_param("si", $data['jenis'], $data['tarif']);
        return $stmt->execute();
    }

    public function delete($id) {
        return $this->conn->query(
            "DELETE FROM tb_tarif WHERE id_tarif=$id"
        );
    }
}
