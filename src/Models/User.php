<?php

class User {
    protected $db;

    public function __construct() {
        $this->db = new Database();
    }

    public function find($id) {
        return $this->db->fetch("SELECT * FROM users WHERE id = ?", [$id]);
    }

    public function findByEmail($email) {
        return $this->db->fetch("SELECT * FROM users WHERE email = ?", [$email]);
    }

    public function create($data) {
        $username = $data['username'] ?? explode('@', $data['email'])[0];
        $role = $data['role'] ?? 'subscriber';
        $status = $data['status'] ?? 'active';
        $password_hash = $data['password_hash'] ?? '';

        $sql = "INSERT INTO users (username, email, password_hash, role, status) VALUES (?, ?, ?, ?, ?)";
        $this->db->query($sql, [
            $username,
            $data['email'],
            $password_hash,
            $role,
            $status
        ]);
        return $this->db->lastInsertId();
    }

    public function update($id, $data) {
        $fields = [];
        $params = [];
        foreach ($data as $key => $value) {
            $fields[] = "$key = ?";
            $params[] = $value;
        }
        $params[] = $id;

        $sql = "UPDATE users SET " . implode(', ', $fields) . ", updated_at = CURRENT_TIMESTAMP WHERE id = ?";
        return $this->db->query($sql, $params);
    }

    public function getMeta($userId, $key) {
        $result = $this->db->fetch("SELECT meta_value FROM user_meta WHERE user_id = ? AND meta_key = ?", [$userId, $key]);
        return $result ? $result['meta_value'] : null;
    }

    public function updateMeta($userId, $key, $value) {
        // Check if exists
        $exists = $this->db->fetch("SELECT id FROM user_meta WHERE user_id = ? AND meta_key = ?", [$userId, $key]);

        if ($exists) {
            $sql = "UPDATE user_meta SET meta_value = ? WHERE id = ?";
            return $this->db->query($sql, [$value, $exists['id']]);
        } else {
            $sql = "INSERT INTO user_meta (user_id, meta_key, meta_value) VALUES (?, ?, ?)";
            return $this->db->query($sql, [$userId, $key, $value]);
        }
    }
}
