<?php
require_once "../app/models/User.php";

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
        $company = $userModel->getById($companyId);

        $this->view("company/dashboard", ['company' => $company]);
    }
}