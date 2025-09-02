<?php namespace App\Controllers;

use App\Models\TeacherModel;
use CodeIgniter\RESTful\ResourceController;

class TeacherController extends ResourceController
{
    protected $format = 'json';

    public function index()
    {
        $teacherModel = new TeacherModel();
        $teachers = $teacherModel->select('teachers.*, auth_user.email, auth_user.first_name, auth_user.last_name')
            ->join('auth_user', 'auth_user.id = teachers.user_id')
            ->findAll();
        return $this->respond($teachers);
    }
}
