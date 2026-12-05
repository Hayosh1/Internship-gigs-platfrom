<?php

class Controller
{
    public function view($view, $data = [])
    {
        extract($data);
        require_once "../app/views/$view.php";
    }

<<<<<<< HEAD
=======
    // Only lets a logged-in user with the right role enter the page
>>>>>>> c5948b02f5ab742245608737eacc380e1f3a6add
    protected function requireRole($role)
    {
        if (($_SESSION['role'] ?? null) !== $role) {
            header("Location: " . BASE_URL . "index.php?url=auth/login");
            exit;
        }
    }
}