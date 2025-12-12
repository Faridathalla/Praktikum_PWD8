<?php
require_once "database.php";

class Kereta {
    private $db;

    public function __construct() {
        $this->db = (new Database())->conn;
    }

    public function getAll() {
        return $this->db->query("SELECT * FROM tiket_kereta ORDER BY id DESC");
    }

    public function insert($nama, $tujuan, $harga) {
        $stmt = $this->db->prepare("INSERT INTO tiket_kereta (nama_kereta, tujuan, harga) VALUES (?, ?, ?)");
        $stmt->bind_param("ssi", $nama, $tujuan, $harga);
        return $stmt->execute();
    }

    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM tiket_kereta WHERE id=?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    public function getById($id) {
        $stmt = $this->db->prepare("SELECT * FROM tiket_kereta WHERE id=?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function update($id, $nama, $tujuan, $harga) {
        $stmt = $this->db->prepare("UPDATE tiket_kereta SET nama_kereta=?, tujuan=?, harga=? WHERE id=?");
        $stmt->bind_param("ssii", $nama, $tujuan, $harga, $id);
        return $stmt->execute();
    }
}
?>
