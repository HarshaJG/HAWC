<?php namespace App\Controllers;

use App\Models\AuthUserModel;
use CodeIgniter\RESTful\ResourceController;

class UserController extends ResourceController
{
    protected $format = 'json';

    public function index()
    {
        $authUserModel = new AuthUserModel();
        $users = $authUserModel->findAll();
        return $this->respond($users);
    }
}
