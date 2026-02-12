<?php

function view($template, $data = []) {
    View::render($template, $data);
}

function url($path = '') {
    $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' || $_SERVER['SERVER_PORT'] == 443) ? "https://" : "http://";
    $domainName = $_SERVER['HTTP_HOST'];
    return $protocol . $domainName . '/' . ltrim($path, '/');
}

function redirect($path) {
    header("Location: " . url($path));
    exit;
}

function dd($data) {
    echo '<pre>';
    var_dump($data);
    echo '</pre>';
    die;
}

function asset($path) {
    return url('assets/' . ltrim($path, '/'));
}

function csrf_field() {
    echo '<input type="hidden" name="csrf_token" value="' . Session::token() . '">';
}

function csrf_verify() {
    if (!isset($_POST['csrf_token']) || !Session::verifyToken($_POST['csrf_token'])) {
        http_response_code(403);
        die('CSRF Token Mismatch');
    }
}
