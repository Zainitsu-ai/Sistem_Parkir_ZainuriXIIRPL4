<?php

class User extends Database {

    public function login($username, $password) {
        $stmt = $this->conn->prepare(
            "SELECT * FROM tb_user WHERE username=? AND status_aktif=1"
        );
        $stmt->bind_param("s", $username);
        $stmt->execute();

        return $stmt->get_result()->fetch_assoc();
    }

    public function getAll() {
        return $this->conn->query("SELECT * FROM tb_user");
    }

    public function store($data) {
        $password = password_hash($data['password'], PASSWORD_DEFAULT);

        $stmt = $this->conn->prepare(
            "INSERT INTO tb_user (username, password, nama_lengkap, role, status_aktif)
             VALUES (?,?,?,?,1)"
        );
        $stmt->bind_param(
            "ssss",
            $data['username'],
            $password,
            $data['nama'],
            $data['role']
        );
        return $stmt->execute();
    }

    public function delete($id) {
        return $this->conn->query("DELETE FROM tb_user WHERE id_user=$id");
    }
}
