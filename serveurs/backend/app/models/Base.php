<?php
namespace app\models;

use PDO;

class Base {
    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    public function getAll() {
        $stmt = $this->db->query("SELECT * FROM my_base ORDER BY id ASC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getByStatus($status) {
        $stmt = $this->db->prepare("SELECT * FROM my_base WHERE status = ?");
        $stmt->execute([$status]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id) {
        $stmt = $this->db->prepare("SELECT * FROM my_base WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function add($data) {
        $stmt = $this->db->prepare("
            INSERT INTO my_base (name, container_id, container_name, host, port, role, status, notes)
            VALUES (:name, :container_id, :container_name, :host, :port, :role, :status, :notes)
        ");
        return $stmt->execute($data);
    }

    public function updateStatus($id, $status) {
        $stmt = $this->db->prepare("UPDATE my_base SET status = :status WHERE id = :id");
        return $stmt->execute(['status' => $status, 'id' => $id]);
    }

    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM my_base WHERE id = ?");
        return $stmt->execute([$id]);
    }
}
