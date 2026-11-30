<?php
require_once "../app/models/Post.php";

class HomeController extends Controller
{
    
    public function index()
    {
        $keyword = trim($_GET['keyword'] ?? '');
        $date    = trim($_GET['date'] ?? '');

        $posts = (new Post())->getApproved($keyword, $date);

        $this->view("home/index", [
            'posts'   => $posts,
            'keyword' => $keyword,
            'date'    => $date
        ]);
    }
}