<?php

require_once __DIR__ . '/../Models/Job.php';

class JobService {
    protected $jobModel;

    public function __construct() {
        $this->jobModel = new Job();
    }

    public function getAllJobs($params = []) {
        // Simple implementation, just returns all published jobs
        // In real implementation, filter by params
        return $this->jobModel->all('publish');
    }

    public function getJob($idOrSlug) {
        if (is_numeric($idOrSlug)) {
            return $this->jobModel->find($idOrSlug);
        }
        return $this->jobModel->findBySlug($idOrSlug);
    }

    public function getJobsByUser($userId) {
        return $this->jobModel->findByUser($userId);
    }

    public function createJob($data) {
        if (empty($data['title'])) {
            throw new Exception("Title is required");
        }
        if (empty($data['user_id'])) {
            throw new Exception("User ID is required");
        }

        $jobId = $this->jobModel->create($data);

        // Handle meta
        if (isset($data['meta']) && is_array($data['meta'])) {
            foreach ($data['meta'] as $key => $value) {
                $this->jobModel->updateMeta($jobId, $key, $value);
            }
        }

        return $jobId;
    }

    public function updateJob($id, $data) {
        if (isset($data['meta']) && is_array($data['meta'])) {
            foreach ($data['meta'] as $key => $value) {
                $this->jobModel->updateMeta($id, $key, $value);
            }
            unset($data['meta']);
        }

        if (!empty($data)) {
            $this->jobModel->update($id, $data);
        }

        return true;
    }

    public function deleteJob($id) {
        return $this->jobModel->delete($id);
    }
}
