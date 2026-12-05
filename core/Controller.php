<?php

class Controller
{
    public function view($view, $data = [])
    {
        extract($data);
        require_once "../app/views/$view.php";
    }

    protected function requireRole($role)
    {
        if (($_SESSION['role'] ?? null) !== $role) {
            header("Location: " . BASE_URL . "index.php?url=auth/login");
            exit;
        }
    }
}