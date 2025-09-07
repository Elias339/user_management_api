<?php
require_once 'User.php';

class UserProfile {
    private $pdo;
    public function __construct() {
        $db = new Database();
        $this->pdo = $db->pdo;
    }

    public function all() {
        $stmt = $this->pdo->query("SELECT * FROM user_profiles");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function find($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM user_profiles WHERE id=:id");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create($data) {
        $stmt = $this->pdo->prepare("INSERT INTO user_profiles (user_id,address,phone) VALUES (:user_id,:address,:phone)");
        return $stmt->execute([
            ':user_id' => $data['user_id'],
            ':address' => $data['address'] ?? null,
            ':phone' => $data['phone'] ?? null
        ]);
    }

    public function update($id, $data) {
        $stmt = $this->pdo->prepare("UPDATE user_profiles SET address=:address,phone=:phone WHERE id=:id");
        return $stmt->execute([
            ':address' => $data['address'],
            ':phone' => $data['phone'],
            ':id' => $id
        ]);
    }

    public function delete($id) {
        $stmt = $this->pdo->prepare("DELETE FROM user_profiles WHERE id=:id");
        return $stmt->execute([':id' => $id]);
    }
}
