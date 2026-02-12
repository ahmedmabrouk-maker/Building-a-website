<?php

class Application {
    protected $db;

    public function __construct() {
        $this->db = new Database();
    }

    public function create($data) {
        $sql = "INSERT INTO applications (job_id, user_id, title, content, status) VALUES (?, ?, ?, ?, ?)";
        $this->db->query($sql, [
            $data['job_id'],
            $data['user_id'],
            $data['title'],
            $data['content'] ?? '',
            $data['status'] ?? 'pending'
        ]);
        return $this->db->lastInsertId();
    }

    public function findByUser($userId) {
        return $this->db->fetchAll("SELECT a.*, j.title as job_title, j.slug as job_slug FROM applications a JOIN jobs j ON a.job_id = j.id WHERE a.user_id = ? ORDER BY a.created_at DESC", [$userId]);
    }

    public function findByJob($jobId) {
        return $this->db->fetchAll("SELECT * FROM applications WHERE job_id = ? ORDER BY created_at DESC", [$jobId]);
    }
}
