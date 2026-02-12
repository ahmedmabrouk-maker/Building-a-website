<?php

class Job {
    protected $db;

    public function __construct() {
        $this->db = new Database();
    }

    public function all($status = 'publish') {
        return $this->db->fetchAll("SELECT * FROM jobs WHERE status = ? ORDER BY created_at DESC", [$status]);
    }

    public function find($id) {
        return $this->db->fetch("SELECT * FROM jobs WHERE id = ?", [$id]);
    }

    public function findBySlug($slug) {
        return $this->db->fetch("SELECT * FROM jobs WHERE slug = ?", [$slug]);
    }

    public function findByUser($userId) {
        return $this->db->fetchAll("SELECT * FROM jobs WHERE user_id = ? ORDER BY created_at DESC", [$userId]);
    }

    public function create($data) {
        $slug = $data['slug'] ?? $this->slugify($data['title']);
        $content = $data['content'] ?? '';
        $excerpt = $data['excerpt'] ?? '';
        $status = $data['status'] ?? 'publish';
        $type = $data['type'] ?? 'job';

        // Check slug uniqueness
        $exists = $this->findBySlug($slug);
        if ($exists) {
            $slug .= '-' . time();
        }

        $sql = "INSERT INTO jobs (user_id, title, slug, content, excerpt, status, type) VALUES (?, ?, ?, ?, ?, ?, ?)";
        $this->db->query($sql, [
            $data['user_id'],
            $data['title'],
            $slug,
            $content,
            $excerpt,
            $status,
            $type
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

        $sql = "UPDATE jobs SET " . implode(', ', $fields) . ", updated_at = CURRENT_TIMESTAMP WHERE id = ?";
        return $this->db->query($sql, $params);
    }

    public function delete($id) {
        return $this->db->query("DELETE FROM jobs WHERE id = ?", [$id]);
    }

    public function getMeta($jobId, $key) {
        $result = $this->db->fetch("SELECT meta_value FROM job_meta WHERE job_id = ? AND meta_key = ?", [$jobId, $key]);
        return $result ? $result['meta_value'] : null;
    }

    public function updateMeta($jobId, $key, $value) {
        // Check if exists
        $exists = $this->db->fetch("SELECT id FROM job_meta WHERE job_id = ? AND meta_key = ?", [$jobId, $key]);

        if ($exists) {
            $sql = "UPDATE job_meta SET meta_value = ? WHERE id = ?";
            return $this->db->query($sql, [$value, $exists['id']]);
        } else {
            $sql = "INSERT INTO job_meta (job_id, meta_key, meta_value) VALUES (?, ?, ?)";
            return $this->db->query($sql, [$jobId, $key, $value]);
        }
    }

    private function slugify($text) {
        // replace non letter or digits by -
        $text = preg_replace('~[^\pL\d]+~u', '-', $text);
        // transliterate
        $text = iconv('utf-8', 'us-ascii//TRANSLIT', $text);
        // remove unwanted characters
        $text = preg_replace('~[^-\w]+~', '', $text);
        // trim
        $text = trim($text, '-');
        // remove duplicate -
        $text = preg_replace('~-+~', '-', $text);
        // lowercase
        $text = strtolower($text);
        if (empty($text)) {
            return 'n-a';
        }
        return $text;
    }
}
