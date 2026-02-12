<?php

require_once __DIR__ . '/../Models/Application.php';

class ApplicationService {
    protected $applicationModel;

    public function __construct() {
        $this->applicationModel = new Application();
    }

    public function applyForJob($userId, $jobId, $data) {
        // Here you might want to check if the user has already applied
        return $this->applicationModel->create([
            'user_id' => $userId,
            'job_id' => $jobId,
            'title' => $data['title'],
            'content' => $data['content'] ?? '',
            'status' => 'pending'
        ]);
    }

    public function getApplicationsByUser($userId) {
        return $this->applicationModel->findByUser($userId);
    }
}
