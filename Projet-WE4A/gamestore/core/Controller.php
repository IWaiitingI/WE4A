<?php

abstract class Controller {

    /**
     * Charge et affiche une vue avec les données passées.
     */
    protected function render(string $view, array $data = []): void {
        extract($data);
        $viewPath = __DIR__ . DIRECTORY_SEPARATOR . '..' . DIRECTORY_SEPARATOR
                  . 'app' . DIRECTORY_SEPARATOR . 'views' . DIRECTORY_SEPARATOR
                  . str_replace('/', DIRECTORY_SEPARATOR, $view) . '.php';
        if (!file_exists($viewPath)) {
            die("Vue introuvable : $viewPath");
        }
        require $viewPath;
    }

    /**
     * Redirige vers une URL.
     */
    protected function redirect(string $url): void {
        header("Location: $url");
        exit();
    }

    /**
     * Vérifie que l'utilisateur est connecté, sinon redirige.
     */
    protected function requireAuth(): void {
        if (!isset($_SESSION['user_id'])) {
            $this->redirect('/connexion.php');
        }
    }

    /**
     * Vérifie que l'utilisateur est admin, sinon redirige.
     */
    protected function requireAdmin(): void {
        if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
            $this->redirect('/index.php');
        }
    }
}
