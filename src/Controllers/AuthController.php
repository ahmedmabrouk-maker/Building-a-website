<?php

require_once __DIR__ . '/../Services/AuthService.php';

class AuthController {
    protected $authService;

    public function __construct() {
        $this->authService = new AuthService();
    }

    public function login() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            csrf_verify();
            $email = $_POST['email'];
            $password = $_POST['password'];

            if ($this->authService->login($email, $password)) {
                redirect('/dashboard');
            } else {
                Session::flash('error', 'Invalid credentials');
            }
        }
        view('auth/login');
    }

    public function register() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            csrf_verify();
            try {
                $this->authService->register($_POST);
                Session::flash('success', 'Registration successful. Please login.');
                redirect('/login');
            } catch (Exception $e) {
                Session::flash('error', $e->getMessage());
            }
        }
        view('auth/register');
    }

    public function logout() {
        $this->authService->logout();
        redirect('/');
    }
}
