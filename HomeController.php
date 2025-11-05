<?php

class HomeController {
    public function index() {
        // cari view relatif terhadap file controller
        $view = __DIR__ . '/../views/home.php';

        // fallback jika struktur folder berbeda (opsional)
        if (!file_exists($view)) {
            $view = dirname(__DIR__, 2) . '/views/home.php';
        }

        if (!file_exists($view)) {
            http_response_code(500);
            echo 'View tidak ditemukan: ' . htmlspecialchars($view);
            return;
        }

        include $view;
    }
}