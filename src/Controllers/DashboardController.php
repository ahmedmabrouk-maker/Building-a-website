<?php

require_once __DIR__ . '/../Services/AuthService.php';
require_once __DIR__ . '/../Services/JobService.php';
require_once __DIR__ . '/../Services/ApplicationService.php';

class DashboardController {
    protected $authService;
    protected $jobService;
    protected $applicationService;

    public function __construct() {
        $this->authService = new AuthService();
        $this->jobService = new JobService();
        $this->applicationService = new ApplicationService();
    }

    public function index() {
        $this->authService->requireLogin();
        $user = $this->authService->currentUser();

        $jobs = [];
        $applications = [];

        if ($user['role'] === 'employer') {
            $jobs = $this->jobService->getJobsByUser($user['id']);
        } else {
            $applications = $this->applicationService->getApplicationsByUser($user['id']);
        }

        view('dashboard/index', [
            'user' => $user,
            'jobs' => $jobs,
            'applications' => $applications
        ]);
    }
}
