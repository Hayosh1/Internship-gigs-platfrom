<?php

require_once "../app/models/User.php";
require_once "../app/models/Post.php";

class AdminController extends Controller
{
    public function __construct()
    {
        $this->requireRole('admin');
    }

    public function index()
    {
        $this->view("admin/dashboard");
    }

    public function users()
    {
        $users = (new User())->getAllUsers();
        $this->view("admin/users", ['users' => $users, 'keyword' => '']);
    }

    public function searchUsers()
    {
        $keyword = trim($_GET['keyword'] ?? '');
        $users = (new User())->searchUsers($keyword);
        $this->view("admin/users", ['users' => $users, 'keyword' => $keyword]);
    }

    public function posts()
    {
        $posts = (new Post())->getAllPosts();
        $this->view("admin/posts", ['posts' => $posts]);
    }

    public function addUser()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->view("admin/add-user", ['errors' => [], 'old' => []]);
            return;
        }

        $old = [
            'first_name'   => trim($_POST['first_name'] ?? ''),
            'last_name'    => trim($_POST['last_name'] ?? ''),
            'email'        => trim($_POST['email'] ?? ''),
            'phone'        => trim($_POST['phone'] ?? ''),
            'username'     => trim($_POST['username'] ?? ''),
            'role'         => $_POST['role'] ?? '',
            'company_name' => trim($_POST['company_name'] ?? '')
        ];
        $password = $_POST['password'] ?? '';

        $userModel = new User();
        $errors = $this->validateUser($old, $userModel, 0);

        if ($userModel->usernameExists($old['username'])) {
            $errors[] = "Username already exists.";
        }
        if (strlen($password) < 6) {
            $errors[] = "Password must be at least 6 characters.";
        }

        $imageName = null;
        $imageError = $this->saveImage($_FILES['profile_image'] ?? null, $imageName);
        if ($imageError) {
            $errors[] = $imageError;
        }

        if (!empty($errors)) {
            $this->view("admin/add-user", ['errors' => $errors, 'old' => $old]);
            return;
        }

        $companyName = ($old['role'] === 'company') ? $old['company_name'] : null;

        $userModel->create(
            $old['first_name'],
            $old['last_name'],
            $old['email'],
            $old['phone'],
            $old['username'],
            password_hash($password, PASSWORD_DEFAULT),
            $old['role'],
            $companyName,
            $imageName
        );

        header("Location: " . BASE_URL . "index.php?url=admin/users");
        exit;
    }

    public function editUser($userId = 0)
    {
        $userModel = new User();
        $user = $userModel->getById((int)$userId);

        if (!$user || $user['role'] === 'admin') {
            header("Location: " . BASE_URL . "index.php?url=admin/users");
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->view("admin/edit-user", ['user' => $user, 'errors' => []]);
            return;
        }

        $new = [
            'first_name'   => trim($_POST['first_name'] ?? ''),
            'last_name'    => trim($_POST['last_name'] ?? ''),
            'email'        => trim($_POST['email'] ?? ''),
            'phone'        => trim($_POST['phone'] ?? ''),
            'role'         => $_POST['role'] ?? '',
            'company_name' => trim($_POST['company_name'] ?? '')
        ];
        $password = $_POST['password'] ?? '';

        $errors = $this->validateUser($new, $userModel, $user['id']);

        if ($password !== '' && strlen($password) < 6) {
            $errors[] = "Password must be at least 6 characters.";
        }

        $imageName = $user['profile_image'];
        $uploaded = null;
        $imageError = $this->saveImage($_FILES['profile_image'] ?? null, $uploaded);
        if ($imageError) {
            $errors[] = $imageError;
        } elseif ($uploaded !== null) {
            $imageName = $uploaded;
        }

        if (!empty($errors)) {
            $user = array_merge($user, $new);
            $this->view("admin/edit-user", ['user' => $user, 'errors' => $errors]);
            return;
        }

        $companyName = ($new['role'] === 'company') ? $new['company_name'] : null;

        $userModel->updateProfile(
            $user['id'],
            $new['first_name'],
            $new['last_name'],
            $new['email'],
            $new['phone'],
            $companyName,
            $imageName
        );
        $userModel->updateRole($user['id'], $new['role']);

        if ($password !== '') {
            $userModel->updatePassword($user['id'], password_hash($password, PASSWORD_DEFAULT));
        }

        header("Location: " . BASE_URL . "index.php?url=admin/users");
        exit;
    }

    public function deleteUser()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $userId = (int)($_POST['user_id'] ?? 0);

            if ($userId !== (int)$_SESSION['user_id']) {
                (new User())->deleteUser($userId);
            }
        }

        header("Location: " . BASE_URL . "index.php?url=admin/users");
        exit;
    }

    public function approvePost()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            (new Post())->updateStatus((int)($_POST['post_id'] ?? 0), 'approved');
        }

        header("Location: " . BASE_URL . "index.php?url=admin/posts");
        exit;
    }

    public function rejectPost()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            (new Post())->updateStatus((int)($_POST['post_id'] ?? 0), 'rejected');
        }

        header("Location: " . BASE_URL . "index.php?url=admin/posts");
        exit;
    }

    public function editApprovedPost()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $gigType = $_POST['gig_type'] ?? '';

            if (in_array($gigType, ['fixed', 'hourly'], true)) {
                (new Post())->update(
                    (int)($_POST['post_id'] ?? 0),
                    trim($_POST['title'] ?? ''),
                    $gigType,
                    (float)($_POST['budget'] ?? 0),
                    trim($_POST['description'] ?? '')
                );
            }
        }

        header("Location: " . BASE_URL . "index.php");
        exit;
    }

    public function removeApprovedPost()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            (new Post())->removeFromWall((int)($_POST['post_id'] ?? 0));
        }

        header("Location: " . BASE_URL . "index.php");
        exit;
    }

    private function validateUser($data, $userModel, $exceptId)
    {
        $errors = [];

        if ($data['first_name'] === '' || $data['last_name'] === '') {
            $errors[] = "First name and last name are required.";
        }
        if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $errors[] = "Enter a valid email.";
        } elseif ($userModel->emailExists($data['email'], $exceptId)) {
            $errors[] = "Email already exists.";
        }
        if (!in_array($data['role'], ['candidate', 'company'], true)) {
            $errors[] = "Choose a valid role.";
        }
        if ($data['role'] === 'company' && $data['company_name'] === '') {
            $errors[] = "Company name is required for a company.";
        }

        return $errors;
    }

    private function saveImage($file, &$imageName)
    {
        $imageName = null;

        if (!$file || $file['error'] === UPLOAD_ERR_NO_FILE) {
            return null;
        }

        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

        if ($file['error'] !== UPLOAD_ERR_OK) {
            return "The image could not be uploaded.";
        }
        if (!in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp'])) {
            return "The image must be jpg, png, gif or webp.";
        }
        if ($file['size'] > 2 * 1024 * 1024) {
            return "The image must be smaller than 2 MB.";
        }
        if (@getimagesize($file['tmp_name']) === false) {
            return "The file is not a valid image.";
        }

        $dir = dirname(__DIR__, 2) . '/public/assets/img/';
        if (!is_dir($dir)) {
            mkdir($dir, 0777, true);
        }

        $newName = 'user_' . time() . '_' . mt_rand(100, 999) . '.' . $ext;
        if (move_uploaded_file($file['tmp_name'], $dir . $newName)) {
            $imageName = $newName;
        }

        return null;
    }
}
