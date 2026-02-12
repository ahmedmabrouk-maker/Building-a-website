<?php

require_once __DIR__ . '/../Models/User.php';
require_once __DIR__ . '/../Session.php';

class AuthService {
    protected $userModel;

    public function __construct() {
        $this->userModel = new User();
    }

    public function register($data) {
        // Validate password
        if (empty($data['password'])) {
            throw new Exception("Password is required");
        }

        // Hash password
        $data['password_hash'] = password_hash($data['password'], PASSWORD_DEFAULT);
        unset($data['password']);

        // Check if email exists
        if ($this->userModel->findByEmail($data['email'])) {
            throw new Exception("Email already registered");
        }

        return $this->userModel->create($data);
    }

    public function login($email, $password) {
        $user = $this->userModel->findByEmail($email);

        if ($user && password_verify($password, $user['password_hash'])) {
            Session::set('user_id', $user['id']);
            return true;
        }

        return false;
    }

    public function logout() {
        Session::remove('user_id');
        session_destroy();
    }

    public function currentUser() {
        if (Session::has('user_id')) {
            return $this->userModel->find(Session::get('user_id'));
        }
        return null;
    }

    public function requireLogin() {
        if (!Session::has('user_id')) {
            redirect('/login');
        }
    }
}
