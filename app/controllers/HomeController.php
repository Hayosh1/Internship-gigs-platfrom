<?php
require_once "../app/models/Post.php";
<<<<<<< HEAD
require_once "../app/models/User.php";
=======
>>>>>>> c5948b02f5ab742245608737eacc380e1f3a6add

class HomeController extends Controller
{
    
    public function index()
    {
<<<<<<< HEAD
        $this->viewPublicPosts();
    }

    public function viewPublicPosts()
    {
        $posts = (new Post())->getApproved();

        $this->view("home/index", [
            'posts'     => $posts,
            'keyword'   => '',
            'date'      => '',
            'signature' => $this->wallSignature()
        ]);
    }

    public function searchListing()
    {
        $keyword = trim($_GET['keyword'] ?? '');
        $date    = trim($_GET['date'] ?? '');

        $posts = (new Post())->search($keyword, $date);

        $this->view("home/index", [
            'posts'     => $posts,
            'keyword'   => $keyword,
            'date'      => $date,
            'signature' => $this->wallSignature()
        ]);
    }

    public function viewCompany($companyId = 0)
    {
        $company = (new User())->getById((int)$companyId);

        if (!$company || $company['role'] !== 'company') {
            header("Location: " . BASE_URL . "index.php");
            exit;
        }

        $posts = (new Post())->getByCompany((int)$companyId, true);

        $this->view("home/company", ['company' => $company, 'posts' => $posts]);
    }

    public function feed()
    {
        header('Content-Type: application/json');
        echo json_encode(['signature' => $this->wallSignature()]);
        exit;
    }

    private function wallSignature()
    {
        $posts = (new Post())->getApproved();
        $text = '';
        foreach ($posts as $post) {
            $text .= $post['id'] . '|' . $post['title'] . '|' . $post['budget'] . '|' . $post['proposal_count'] . ';';
        }
        return md5($text);
=======
        $keyword = trim($_GET['keyword'] ?? '');
        $date    = trim($_GET['date'] ?? '');

        $posts = (new Post())->getApproved($keyword, $date);

        $this->view("home/index", [
            'posts'   => $posts,
            'keyword' => $keyword,
            'date'    => $date
        ]);
>>>>>>> c5948b02f5ab742245608737eacc380e1f3a6add
    }
}