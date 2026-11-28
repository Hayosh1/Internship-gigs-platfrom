<?php
require_once "../app/models/User.php";

class TestController extends Controller
{
    public function index()
    {
        $users = (new User())->getAllUsers();
        echo "<pre>";
        print_r($users);
        echo "</pre>";
    }
}
