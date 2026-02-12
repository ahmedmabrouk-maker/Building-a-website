<?php

require_once __DIR__ . '/../Services/JobService.php';
require_once __DIR__ . '/../Services/ApplicationService.php';
require_once __DIR__ . '/../Services/AuthService.php';

class JobController {
    protected $jobService;
    protected $applicationService;
    protected $authService;

    public function __construct() {
        $this->jobService = new JobService();
        $this->applicationService = new ApplicationService();
        $this->authService = new AuthService();
    }

    public function index() {
        $jobs = $this->jobService->getAllJobs();
        view('jobs/index', ['jobs' => $jobs]);
    }

    public function show($slug) {
        $job = $this->jobService->getJob($slug);
        if (!$job) {
            http_response_code(404);
            view('errors/404');
            return;
        }
        view('jobs/show', ['job' => $job]);
    }

    public function create() {
        if (!Session::has('user_id')) {
            redirect('/login');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            csrf_verify();
            try {
                $data = [
                    'title' => $_POST['title'],
                    'content' => $_POST['content'],
                    'user_id' => Session::get('user_id'),
                    'status' => 'publish', // Or 'draft'
                    'type' => 'job'
                ];
                $this->jobService->createJob($data);
                Session::flash('success', 'Job posted successfully.');
                redirect('/jobs');
            } catch (Exception $e) {
                Session::flash('error', $e->getMessage());
            }
        }
        view('jobs/create');
    }

    public function apply($slug) {
        if (!Session::has('user_id')) {
            Session::flash('error', 'Please login to apply.');
            redirect('/login');
        }

        $job = $this->jobService->getJob($slug);
        if (!$job) {
            http_response_code(404);
            view('errors/404');
            return;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            csrf_verify();
            try {
                $this->applicationService->applyForJob(
                    Session::get('user_id'),
                    $job['id'],
                    [
                        'title' => 'Application for ' . $job['title'],
                        'content' => $_POST['cover_letter'] ?? ''
                    ]
                );
                Session::flash('success', 'Application submitted successfully!');
                redirect('/dashboard');
            } catch (Exception $e) {
                Session::flash('error', $e->getMessage());
            }
        }

        view('jobs/apply', ['job' => $job]);
    }
}
