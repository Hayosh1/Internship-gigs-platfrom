<?php
require_once "../app/models/User.php";
require_once "../app/models/Post.php";

class CompanyController extends Controller
{
    public function index()
    {
        $this->dashboard();
    }

    public function dashboard()
    {
        $companyId = 2; // temporary: TechCo. Will be the logged-in user later.

        $userModel = new User();
        $postModel = new Post();

        $company = $userModel->getById($companyId);
        $posts = $postModel->getByCompany($companyId);

        $this->view("company/dashboard", [
            'company' => $company,
            'posts'   => $posts
        ]);
    }
        // Shows the empty form
    public function create()
    {
        $this->view("company/add_post", ['errors' => [], 'old' => []]);
    }

    // Receives the form and saves the post
    public function store()
    {
        $companyId = 2; // temporary: TechCo

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: " . BASE_URL . "index.php?url=company/create");
            exit;
        }

        $title       = trim($_POST['title'] ?? '');
        $gigType     = $_POST['gig_type'] ?? '';
        $budget      = $_POST['budget'] ?? '';
        $description = trim($_POST['description'] ?? '');

        $errors = [];
        if ($title === '') {
            $errors[] = "Title is required.";
        }
        if (!in_array($gigType, ['fixed', 'hourly'])) {
            $errors[] = "Choose a gig type.";
        }
        if (!is_numeric($budget) || $budget <= 0) {
            $errors[] = "Budget must be a number greater than 0.";
        }
        if ($description === '') {
            $errors[] = "Description is required.";
        }

        if (!empty($errors)) {
            $this->view("company/add_post", ['errors' => $errors, 'old' => $_POST]);
            return;
        }

        $postModel = new Post();
        $postModel->create($companyId, $title, $gigType, (float)$budget, $description);

        header("Location: " . BASE_URL . "index.php?url=company");
        exit;
    }
}