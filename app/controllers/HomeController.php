<?php

class HomeController extends Controller {
    public function index() {
        $jsonPath = __DIR__ . '/../../cases.json';
        $cases = [];
        if (file_exists($jsonPath)) {
            $jsonData = file_get_contents($jsonPath);
            $cases = json_decode($jsonData, true) ?? [];
        }

        $this->view('main/index', ['cases' => $cases]);
    }
}

