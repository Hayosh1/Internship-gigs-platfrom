<?php
require_once "../app/models/User.php";
require_once "../app/models/Post.php";
require_once "../app/models/Proposal.php";
require_once "../app/models/SavedPost.php";

class CandidateController extends Controller
{
    private $candidateId;

    public function __construct()
    {
        $this->requireRole('candidate');
        $this->candidateId = $_SESSION['user_id'];
    }

    public function index()
    {
        $this->viewPosts();
    }

   

    public function viewPosts()
    {
        $posts = (new Post())->getApproved();
        $this->view("candidate/posts", ['posts' => $posts, 'keyword' => '', 'date' => '']);
    }

    
    public function searchListing()
    {
        $keyword = trim($_GET['keyword'] ?? '');
        $date    = trim($_GET['date'] ?? '');

<<<<<<< HEAD
        $posts = (new Post())->search($keyword, $date);
=======
        $posts = (new Post())->getApproved($keyword, $date);
>>>>>>> c5948b02f5ab742245608737eacc380e1f3a6add
        $this->view("candidate/posts", ['posts' => $posts, 'keyword' => $keyword, 'date' => $date]);
    }

    

    public function proposalForm($postId = 0)
    {
        $post = (new Post())->getById((int)$postId);

       
        if (!$post || $post['status'] !== 'approved') {
            header("Location: " . BASE_URL . "index.php?url=candidate");
            exit;
        }

        $this->view("candidate/proposal_form", ['post' => $post, 'error' => null]);
    }

   

    public function submitProposal($postId = 0)
    {
        $postId = (int)$postId;
        $post = (new Post())->getById($postId);

        if (!$post || $post['status'] !== 'approved' || $_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: " . BASE_URL . "index.php?url=candidate");
            exit;
        }

        $message = trim($_POST['message'] ?? '');
        $proposal = new Proposal();
        $error = null;

        if ($message === '') {
            $error = "Please write a message.";
        } elseif ($proposal->exists($postId, $this->candidateId)) {
            $error = "You already applied to this post.";
        }

        if ($error) {
            $this->view("candidate/proposal_form", ['post' => $post, 'error' => $error]);
            return;
        }

        $proposal->create($postId, $this->candidateId, $message);
        header("Location: " . BASE_URL . "index.php?url=candidate&sent=1");
        exit;
    }
	    

    public function savePost($postId = 0)
    {
        $postId = (int)$postId;
        $post = (new Post())->getById($postId);

        if ($post && $post['status'] === 'approved' && $_SERVER['REQUEST_METHOD'] === 'POST') {
            (new SavedPost())->save($this->candidateId, $postId);
<<<<<<< HEAD

            if (($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'XMLHttpRequest') {
                header('Content-Type: application/json');
                echo json_encode(['success' => true]);
                exit;
            }

=======
>>>>>>> c5948b02f5ab742245608737eacc380e1f3a6add
            header("Location: " . BASE_URL . "index.php?url=candidate&saved=1");
            exit;
        }

<<<<<<< HEAD
        if (($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'XMLHttpRequest') {
            header('Content-Type: application/json');
            echo json_encode(['success' => false]);
            exit;
        }

=======
>>>>>>> c5948b02f5ab742245608737eacc380e1f3a6add
        header("Location: " . BASE_URL . "index.php?url=candidate");
        exit;
    }

   

    public function removeSaved($postId = 0)
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            (new SavedPost())->remove($this->candidateId, (int)$postId);
        }
        header("Location: " . BASE_URL . "index.php?url=candidate/viewSavedPosts");
        exit;
    }

   

    public function viewSavedPosts()
    {
        $posts = (new SavedPost())->getByUser($this->candidateId);
        $this->view("candidate/saved", ['posts' => $posts]);
    }
	    

    public function viewProfile()
    {
        $user = (new User())->getById($this->candidateId);
        $this->view("candidate/profile", ['user' => $user, 'errors' => [], 'success' => false]);
    }

    

    public function editProfile()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: " . BASE_URL . "index.php?url=candidate/viewProfile");
            exit;
        }

        $userModel = new User();
        $user = $userModel->getById($this->candidateId);

        $firstName = trim($_POST['first_name'] ?? '');
        $lastName  = trim($_POST['last_name'] ?? '');
        $email     = trim($_POST['email'] ?? '');
        $phone     = trim($_POST['phone'] ?? '');

        $errors = [];
        if ($firstName === '' || $lastName === '') {
            $errors[] = "First name and last name are required.";
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = "Enter a valid email.";
        } elseif ($userModel->emailExists($email, $this->candidateId)) {
            $errors[] = "This email is already used by another account.";
        }

        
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

        $imageName = $user['profile_image'];

        
        $user['first_name'] = $firstName;
        $user['last_name']  = $lastName;
        $user['email']      = $email;
        $user['phone']      = $phone;

        if (!empty($errors)) {
            $this->view("candidate/profile", ['user' => $user, 'errors' => $errors, 'success' => false]);
            return;
        }

        if ($newExt !== null) {
            $dir = dirname(__DIR__, 2) . '/public/assets/img/';
            if (!is_dir($dir)) {
                mkdir($dir, 0777, true);
            }
            $newName = 'candidate_' . $this->candidateId . '_' . time() . '.' . $newExt;
            if (move_uploaded_file($file['tmp_name'], $dir . $newName)) {
                $imageName = $newName;
            }
        }

        
        $userModel->updateProfile($this->candidateId, $firstName, $lastName, $email, $phone, $user['company_name'], $imageName);
        $user['profile_image'] = $imageName;

        $this->view("candidate/profile", ['user' => $user, 'errors' => [], 'success' => true]);
    }
}