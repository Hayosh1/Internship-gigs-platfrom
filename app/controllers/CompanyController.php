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
}