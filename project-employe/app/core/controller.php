
<?php

class Controller
{
    protected function view($file, $data = [])
    {
        extract($data);

        $viewPath = dirname(__DIR__) . '/views/' . $file . '.php';

        if (!file_exists($viewPath)) {
            die("View tidak ditemukan: " . $viewPath);
        }

        require $viewPath;
    }

    protected function redirect($url)
    {
        $baseUrl = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');

        if (filter_var($url, FILTER_VALIDATE_URL)) {
            header("Location: " . $url);
        } else {
            $url = ltrim($url, '/');

            header("Location: " . $baseUrl . "/index.php?route=" . urlencode($url));
        }

        exit;
    }

    protected function flash($type, $message)
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $_SESSION['flash'] = [
            'type' => $type,
            'message' => $message
        ];
    }
}
