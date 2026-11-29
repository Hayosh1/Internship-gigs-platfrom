<?php
require_once "../app/models/User.php";
require_once "../app/models/Post.php";
require_once "../app/models/Proposal.php";

// Method names follow the Company class in the class diagram.
class CompanyController extends Controller
{
    // TEMPORARY: until login is ready we pretend TechCo (user id 2) is logged in.
    // When login exists, replace this value with the logged-in user's id.
    private $companyId = 2;

    public function index()
    {
        $this->viewDashboard();
    }

    /* ---------- viewDashboard() ---------- */

    public function viewDashboard()
    {
        $company = (new User())->getById($this->companyId);
        $posts = (new Post())->getByCompany($this->companyId);

        $stats = ['total' => count($posts), 'pending' => 0, 'approved' => 0,
                  'rejected' => 0, 'closed' => 0, 'proposals' => 0];
        foreach ($posts as $post) {
            $stats[$post['status']]++;
            $stats['proposals'] += (int)$post['proposal_count'];
        }

        $this->view("company/dashboard", ['company' => $company, 'stats' => $stats]);
    }

    /* ---------- viewPosts() and searchPosts(keyword) ---------- */

    public function viewPosts()
    {
        $posts = (new Post())->getByCompany($this->companyId);
        $this->view("company/posts", ['posts' => $posts, 'keyword' => '']);
    }

    public function searchPosts($keyword = '')
    {
        $keyword = trim($_GET['keyword'] ?? $keyword);

        $postModel = new Post();
        $posts = ($keyword === '')
            ? $postModel->getByCompany($this->companyId)
            : $postModel->searchByCompany($this->companyId, $keyword);

        $this->view("company/posts", ['posts' => $posts, 'keyword' => $keyword]);
    }

    /* ---------- addInternshipPost(post) ---------- */

    // Shows the empty form
    public function addPostForm()
    {
        $this->view("company/add_post", ['errors' => [], 'old' => []]);
    }

    // Receives the form and saves the post as pending
    public function addInternshipPost()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: " . BASE_URL . "index.php?url=company/addPostForm");
            exit;
        }

        $title       = trim($_POST['title'] ?? '');
        $gigType     = $_POST['gig_type'] ?? '';
        $budget      = $_POST['budget'] ?? '';
        $description = trim($_POST['description'] ?? '');

        $errors = $this->validatePost($title, $gigType, $budget, $description);

        if (!empty($errors)) {
            $this->view("company/add_post", ['errors' => $errors, 'old' => $_POST]);
            return;
        }

        (new Post())->create($this->companyId, $title, $gigType, (float)$budget, $description);

        header("Location: " . BASE_URL . "index.php?url=company/viewPosts");
        exit;
    }

    /* ---------- editPost(postId) ---------- */

    // Shows the form filled with the post's current data
    public function editPostForm($postId = 0)
    {
        $post = (new Post())->getById((int)$postId);
        $this->checkOwner($post);

        $this->view("company/edit_post", ['post' => $post, 'errors' => []]);
    }

    // Saves the changes
    public function editPost($postId = 0)
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            die("Invalid request.");
        }

        $postModel = new Post();
        $post = $postModel->getById((int)$postId);
        $this->checkOwner($post);

        $title       = trim($_POST['title'] ?? '');
        $gigType     = $_POST['gig_type'] ?? '';
        $budget      = $_POST['budget'] ?? '';
        $description = trim($_POST['description'] ?? '');

        $errors = $this->validatePost($title, $gigType, $budget, $description);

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

        header("Location: " . BASE_URL . "index.php?url=company/viewPosts");
        exit;
    }

    /* ---------- deletePost(postId) ---------- */

    public function deletePost($postId = 0)
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            die("Invalid request.");
        }

        $postModel = new Post();
        $post = $postModel->getById((int)$postId);
        $this->checkOwner($post);

        $postModel->delete($post['id']);

        header("Location: " . BASE_URL . "index.php?url=company/viewPosts");
        exit;
    }

    /* ---------- viewCandidateProposals(id) ---------- */

    // Shows the proposals of one post
    public function viewCandidateProposals($postId = 0)
    {
        $post = (new Post())->getById((int)$postId);
        $this->checkOwner($post);

        $proposals = (new Proposal())->getByPost($post['id']);

        $this->view("company/proposals", ['post' => $post, 'proposals' => $proposals]);
    }

    /* ---------- acceptProposal(id) ---------- */

    // The proposal becomes accepted and the post is removed from the wall
    public function acceptProposal($proposalId = 0)
    {
        list($proposal, $post) = $this->loadOwnedProposal($proposalId);

        (new Proposal())->accept($proposal['id']);
        (new Post())->removeFromWall($post['id']);

        header("Location: " . BASE_URL . "index.php?url=company/viewCandidateProposals/" . $post['id']);
        exit;
    }

    /* ---------- rejectProposal(id) ---------- */

    // Only the proposal changes
    public function rejectProposal($proposalId = 0)
    {
        list($proposal, $post) = $this->loadOwnedProposal($proposalId);

        (new Proposal())->reject($proposal['id']);

        header("Location: " . BASE_URL . "index.php?url=company/viewCandidateProposals/" . $post['id']);
        exit;
    }

    /* ---------- viewProfile() and editProfile() ---------- */

    public function viewProfile()
    {
        $company = (new User())->getById($this->companyId);
        $this->view("company/profile", ['company' => $company, 'errors' => [], 'success' => false]);
    }

    public function editProfile()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            die("Invalid request.");
        }

        $userModel = new User();
        $company = $userModel->getById($this->companyId);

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
        } elseif ($userModel->emailExists($email, $this->companyId)) {
            $errors[] = "This email is already used by another account.";
        }

        // Optional profile image
        $file = $_FILES['profile_image'] ?? null;
        $newExt = null;
        if ($file && $file['error'] !== UPLOAD_ERR_NO_FILE) {
            $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
            if ($file['error'] !== UPLOAD_ERR_OK) {
                $errors[] = "The image could not be uploaded.";
            } elseif (!in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp'])) {
                $errors[] = "The image must be jpg, png, gif or webp.";
            } elseif ($file['size'] > 2 * 1024 * 1024) {
                $errors[] = "The image must be smaller than 2 MB.";
            } elseif (@getimagesize($file['tmp_name']) === false) {
                $errors[] = "The file is not a valid image.";
            } else {
                $newExt = $ext;
            }
        }

        $imageName = $company['profile_image'];

        // show the typed values again
        $company['first_name']   = $firstName;
        $company['last_name']    = $lastName;
        $company['company_name'] = $companyName;
        $company['email']        = $email;
        $company['phone']        = $phone;

        if (!empty($errors)) {
            $this->view("company/profile", ['company' => $company, 'errors' => $errors, 'success' => false]);
            return;
        }

        if ($newExt !== null) {
            $dir = dirname(__DIR__, 2) . '/public/assets/img/';
            if (!is_dir($dir)) {
                mkdir($dir, 0777, true);
            }
            $newName = 'company_' . $this->companyId . '_' . time() . '.' . $newExt;
            if (move_uploaded_file($file['tmp_name'], $dir . $newName)) {
                $imageName = $newName;
            }
        }

        $userModel->updateProfile($this->companyId, $firstName, $lastName, $email, $phone, $companyName, $imageName);
        $company['profile_image'] = $imageName;

        $this->view("company/profile", ['company' => $company, 'errors' => [], 'success' => true]);
    }

    /* ---------- changePassword() ---------- */

    public function changePasswordForm()
    {
        $this->view("company/change_password", ['errors' => [], 'success' => false]);
    }

    public function changePassword()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            die("Invalid request.");
        }

        $userModel = new User();
        $company = $userModel->getById($this->companyId);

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

        $userModel->updatePassword($this->companyId, password_hash($new, PASSWORD_DEFAULT));
        $this->view("company/change_password", ['errors' => [], 'success' => true]);
    }

    /* ---------- Private helpers (not in the class diagram) ---------- */

    // A company may only touch its own posts
    private function checkOwner($post)
    {
        if (!$post || $post['company_id'] != $this->companyId) {
            die("Not allowed.");
        }
    }

    // Finds a proposal, makes sure it belongs to one of this company's posts
    // and that it can still be answered
    private function loadOwnedProposal($proposalId)
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            die("Invalid request.");
        }

        $proposal = (new Proposal())->getProposal((int)$proposalId);
        if (!$proposal) {
            die("Proposal not found.");
        }

        $post = (new Post())->getById($proposal['post_id']);
        $this->checkOwner($post);

        if ($proposal['status'] !== 'pending' || $post['status'] !== 'approved') {
            die("This proposal can no longer be changed.");
        }

        return [$proposal, $post];
    }

    // Returns a list of error messages (empty list = valid)
    private function validatePost($title, $gigType, $budget, $description)
    {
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
        return $errors;
    }
}
