<?php
require_once __DIR__ . '/Database.php';

class User {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function register($login, $password, $full_name, $phone, $email) {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $this->db->prepare(
            "INSERT INTO users (login, password, full_name, phone, email) VALUES (?, ?, ?, ?, ?)"
        );
        $stmt->bind_param('sssss', $login, $hash, $full_name, $phone, $email);
        return $stmt->execute();
    }

    public function findByLogin($login) {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE login = ?");
        $stmt->bind_param('s', $login);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function loginExists($login) {
        $stmt = $this->db->prepare("SELECT id FROM users WHERE login = ?");
        $stmt->bind_param('s', $login);
        $stmt->execute();
        return $stmt->get_result()->num_rows > 0;
    }

    public function emailExists($email) {
        $stmt = $this->db->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->bind_param('s', $email);
        $stmt->execute();
        return $stmt->get_result()->num_rows > 0;
    }
}
