<?php

class Controller {
    protected function view($view, $data = []) {
        extract($data);
        require_once __DIR__ . '/../views/' . $view . '.php';
    }

    protected function redirect($url) {
        $config = require __DIR__ . '/../config/config.php';
        header("Location: " . $config['base_url'] . $url);
        exit;
    }
}
