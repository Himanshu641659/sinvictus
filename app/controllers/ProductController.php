<?php

class ProductController extends Controller {
    public function show($slug = null) {
        if (!$slug && isset($_GET['slug'])) {
            $slug = $_GET['slug'];
        }

        if (!$slug) {
            http_response_code(404);
            echo "Product not found";
            return;
        }

        // Map common URL slugs to product folder/file names
        $map = [
            'cctv-analytics' => 'cctv',
            'engineering-solutions' => 'engineering',
        ];

        $viewName = $map[$slug] ?? $slug;

        $viewPathIndex = __DIR__ . '/../views/products/' . $viewName . '/index.php';
        $viewPathSingle = __DIR__ . '/../views/products/' . $viewName . '.php';

        if (file_exists($viewPathIndex)) {
            $this->view('products/' . $viewName . '/index');
        } elseif (file_exists($viewPathSingle)) {
            $this->view('products/' . $viewName);
        } else {
            http_response_code(404);
            echo "Product page not found";
        }
    }

    public function cctv() {
        $this->show('cctv-analytics');
    }

    public function engineering() {
        $this->show('engineering-solutions');
    }
}
