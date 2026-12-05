<?php
require_once "../app/models/User.php";

class AuthController extends Controller
{
    public function login()
    {
        $error = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = trim($_POST['username'] ?? '');
            $password = $_POST['password'] ?? '';

            $user = (new User())->getByUsername($username);

            if ($user && password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['role']    = $user['role'];

                header("Location: " . BASE_URL . "index.php?url=" . $user['role']);
                exit;
            }

            $error = "Wrong username or password";
        }

        $this->view("auth/login", ['error' => $error]);
    }

    public function logout()
    {
        session_destroy();
        header("Location: " . BASE_URL . "index.php?url=auth/login");
        exit;
    }
	    

    public function register()
    {
        $errors = [];
        $old = [
            'first_name' => '', 'last_name' => '', 'email' => '', 'phone' => '',
            'username' => '', 'role' => 'candidate', 'company_name' => ''
        ];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            foreach ($old as $key => $value) {
                $old[$key] = trim($_POST[$key] ?? '');
            }
            $password = $_POST['password'] ?? '';
            $confirm  = $_POST['confirm_password'] ?? '';

            $userModel = new User();

            if ($old['first_name'] === '' || $old['last_name'] === '') {
                $errors[] = "First name and last name are required.";
            }
            if (!filter_var($old['email'], FILTER_VALIDATE_EMAIL)) {
                $errors[] = "Enter a valid email.";
            } elseif ($userModel->emailExists($old['email'], 0)) {
                $errors[] = "This email is already used.";
            }
            if (!preg_match('/^[A-Za-z0-9_]{3,30}$/', $old['username'])) {
                $errors[] = "Username must be 3-30 letters, numbers or underscore.";
            } elseif ($userModel->usernameExists($old['username'])) {
                $errors[] = "This username is already taken.";
            }
            if (strlen($password) < 6) {
                $errors[] = "Password must be at least 6 characters.";
            }
            if ($password !== $confirm) {
                $errors[] = "Password and confirmation do not match.";
            }

            
            if (!in_array($old['role'], ['candidate', 'company'], true)) {
                $errors[] = "Choose a valid account type.";
            }
            if ($old['role'] === 'company' && $old['company_name'] === '') {
                $errors[] = "Company name is required for a company account.";
            }

            if (empty($errors)) {
                $companyName = ($old['role'] === 'company') ? $old['company_name'] : null;

                $newId = $userModel->create(
                    $old['first_name'], $old['last_name'], $old['email'], $old['phone'],
                    $old['username'], password_hash($password, PASSWORD_DEFAULT),
                    $old['role'], $companyName
                );

                if ($newId) {
<<<<<<< HEAD
=======
                    // log the new user in right away
>>>>>>> c5948b02f5ab742245608737eacc380e1f3a6add
                    session_regenerate_id(true);
                    $_SESSION['user_id'] = $newId;
                    $_SESSION['role']    = $old['role'];

                    header("Location: " . BASE_URL . "index.php?url=" . $old['role']);
                    exit;
                }
                $errors[] = "Could not create the account. Try again.";
            }
        }

        $this->view("auth/register", ['errors' => $errors, 'old' => $old]);
    }
}