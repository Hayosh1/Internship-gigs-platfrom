<?php
require_once "../app/models/User.php";
require_once "../app/models/Post.php";
require_once "../app/models/Proposal.php";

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
        // Shows the proposals of one post
    public function proposals($postId = 0)
    {
        $companyId = 2; // temporary: TechCo

        $post = (new Post())->getById((int)$postId);

        // A company may only see proposals of its own posts
        if (!$post || $post['company_id'] != $companyId) {
            die("Post not found.");
        }

        $proposals = (new Proposal())->getByPost($post['id']);

        $this->view("company/proposals", ['post' => $post, 'proposals' => $proposals]);
    }

    // Accept: proposal becomes accepted and the post is closed
    public function accept($proposalId = 0)
    {
        $companyId = 2; // temporary: TechCo

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            die("Invalid request.");
        }

        $proposalModel = new Proposal();
        $postModel = new Post();

        $proposal = $proposalModel->getById((int)$proposalId);
        $post = $proposal ? $postModel->getById($proposal['post_id']) : null;

        if (!$post || $post['company_id'] != $companyId) {
            die("Proposal not found.");
        }

        $proposalModel->updateStatus($proposal['id'], 'accepted');
        $postModel->close($post['id']);

        header("Location: " . BASE_URL . "index.php?url=company");
        exit;
    }

    // Reject: only the proposal changes
    public function reject($proposalId = 0)
    {
        $companyId = 2; // temporary: TechCo

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            die("Invalid request.");
        }

        $proposalModel = new Proposal();
        $postModel = new Post();

        $proposal = $proposalModel->getById((int)$proposalId);
        $post = $proposal ? $postModel->getById($proposal['post_id']) : null;

        if (!$post || $post['company_id'] != $companyId) {
            die("Proposal not found.");
        }

        $proposalModel->updateStatus($proposal['id'], 'rejected');

        header("Location: " . BASE_URL . "index.php?url=company/proposals/" . $post['id']);
        exit;
    }
        // Shows the form filled with the post's current data
    public function edit($postId = 0)
    {
        $companyId = 2; // temporary: TechCo

        $post = (new Post())->getById((int)$postId);
        if (!$post || $post['company_id'] != $companyId) {
            die("Post not found.");
        }

        $this->view("company/edit_post", ['post' => $post, 'errors' => []]);
    }

    // Saves the changes
    public function update($postId = 0)
    {
        $companyId = 2; // temporary: TechCo

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            die("Invalid request.");
        }

        $postModel = new Post();
        $post = $postModel->getById((int)$postId);
        if (!$post || $post['company_id'] != $companyId) {
            die("Post not found.");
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
            // show the form again with what the user typed
            $post['title']       = $title;
            $post['gig_type']    = $gigType;
            $post['budget']      = $budget;
            $post['description'] = $description;
            $this->view("company/edit_post", ['post' => $post, 'errors' => $errors]);
            return;
        }

        $postModel->update($post['id'], $title, $gigType, (float)$budget, $description);

        header("Location: " . BASE_URL . "index.php?url=company");
        exit;
    }

    // Deletes the post
    public function delete($postId = 0)
    {
        $companyId = 2; // temporary: TechCo

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            die("Invalid request.");
        }

        $postModel = new Post();
        $post = $postModel->getById((int)$postId);
        if (!$post || $post['company_id'] != $companyId) {
            die("Post not found.");
        }

        $postModel->delete($post['id']);

        header("Location: " . BASE_URL . "index.php?url=company");
        exit;
    }
        // Profile page (shows the form with current data)
    public function profile()
    {
        $companyId = 2; // temporary: TechCo

        $company = (new User())->getById($companyId);
        $this->view("company/profile", ['company' => $company, 'errors' => [], 'success' => false]);
    }

    // Saves the profile changes
    public function updateProfile()
    {
        $companyId = 2; // temporary: TechCo

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            die("Invalid request.");
        }

        $userModel = new User();
        $company = $userModel->getById($companyId);

        $firstName   = trim($_POST['first_name'] ?? '');
        $lastName    = trim($_POST['last_name'] ?? '');
        $companyName = trim($_POST['company_name'] ?? '');
        $email       = trim($_POST['email'] ?? '');
        $phone       = trim($_POST['phone'] ?? '');

        $errors = [];
        if ($firstName === '' || $lastName === '') {
            $errors[] = "First name and last name are required.";
        }
        if ($companyName === '') {
            $errors[] = "Company name is required.";
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = "Enter a valid email.";
        } elseif ($userModel->emailExists($email, $companyId)) {
            $errors[] = "This email is already used by another account.";
        }

        // Show the typed values again
        $company['first_name']   = $firstName;
        $company['last_name']    = $lastName;
        $company['company_name'] = $companyName;
        $company['email']        = $email;
        $company['phone']        = $phone;

        if (!empty($errors)) {
            $this->view("company/profile", ['company' => $company, 'errors' => $errors, 'success' => false]);
            return;
        }

        $userModel->updateProfile($companyId, $firstName, $lastName, $email, $phone, $companyName);
        $this->view("company/profile", ['company' => $company, 'errors' => [], 'success' => true]);
    }

    // Change password page
    public function password()
    {
        $this->view("company/change_password", ['errors' => [], 'success' => false]);
    }

    // Saves the new password
    public function updatePassword()
    {
        $companyId = 2; // temporary: TechCo

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            die("Invalid request.");
        }

        $userModel = new User();
        $company = $userModel->getById($companyId);

        $current = $_POST['current_password'] ?? '';
        $new     = $_POST['new_password'] ?? '';
        $confirm = $_POST['confirm_password'] ?? '';

        $errors = [];
        if (!password_verify($current, $company['password'])) {
            $errors[] = "Current password is wrong.";
        }
        if (strlen($new) < 6) {
            $errors[] = "New password must be at least 6 characters.";
        }
        if ($new !== $confirm) {
            $errors[] = "New password and confirmation do not match.";
        }

        if (!empty($errors)) {
            $this->view("company/change_password", ['errors' => $errors, 'success' => false]);
            return;
        }

        $userModel->updatePassword($companyId, password_hash($new, PASSWORD_DEFAULT));
        $this->view("company/change_password", ['errors' => [], 'success' => true]);
    }
}