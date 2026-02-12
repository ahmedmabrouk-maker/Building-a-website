<?php

class View {
    public static function render($template, $data = []) {
        extract($data);

        // Convert 'jobs.index' to 'jobs/index'
        $template = str_replace('.', '/', $template);

        $path = __DIR__ . "/../templates/{$template}.php";

        if (file_exists($path)) {
            require $path;
        } else {
            throw new Exception("View template not found: {$template}");
        }
    }
}
