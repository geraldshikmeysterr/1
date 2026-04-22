<?php
require_once __DIR__ . '/Database.php';

class Application {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function create($user_id, $course_name, $start_date, $payment_method) {
        $stmt = $this->db->prepare(
            "INSERT INTO applications (user_id, course_name, start_date, payment_method) VALUES (?, ?, ?, ?)"
        );
        $stmt->bind_param('isss', $user_id, $course_name, $start_date, $payment_method);
        return $stmt->execute();
    }

    public function getByUser($user_id) {
        $stmt = $this->db->prepare(
            "SELECT a.*, r.review_text FROM applications a
             LEFT JOIN reviews r ON r.application_id = a.id
             WHERE a.user_id = ? ORDER BY a.created_at DESC"
        );
        $stmt->bind_param('i', $user_id);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function getAll() {
        $result = $this->db->query(
            "SELECT a.*, u.login, u.full_name, u.phone, u.email
             FROM applications a JOIN users u ON a.user_id = u.id
             ORDER BY a.created_at DESC"
        );
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function updateStatus($id, $status) {
        $stmt = $this->db->prepare("UPDATE applications SET status = ? WHERE id = ?");
        $stmt->bind_param('si', $status, $id);
        return $stmt->execute();
    }

    public function addReview($user_id, $application_id, $review_text) {
        $stmt = $this->db->prepare(
            "INSERT INTO reviews (user_id, application_id, review_text) VALUES (?, ?, ?)"
        );
        $stmt->bind_param('iis', $user_id, $application_id, $review_text);
        return $stmt->execute();
    }
}
