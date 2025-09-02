<?php namespace App\Controllers;

use App\Models\AuthUserModel;
use App\Models\TeacherModel;
use CodeIgniter\RESTful\ResourceController;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;

class AuthController extends ResourceController
{
    protected $format = 'json';

    public function register()
    {
        $authUserModel = new AuthUserModel();
        $teacherModel = new TeacherModel();
        $db = \Config\Database::connect();
        $db->transStart();

        $data = $this->request->getJSON();
        $userData = [
            'email' => $data->email,
            'first_name' => $data->first_name,
            'last_name' => $data->last_name,
            'password' => password_hash($data->password, PASSWORD_DEFAULT),
        ];
        $authUserModel->insert($userData);
        $userId = $authUserModel->getInsertID();

        $teacherData = [
            'user_id' => $userId,
            'university_name' => $data->university_name,
            'gender' => $data->gender,
            'year_joined' => $data->year_joined,
        ];
        $teacherModel->insert($teacherData);
        $db->transComplete();

        if ($db->transStatus() === false) {
            return $this->fail('Registration failed', 500);
        }
        return $this->respondCreated(['message' => 'User and teacher registered successfully']);
    }

    public function login()
    {
        $authUserModel = new AuthUserModel();
        $data = $this->request->getJSON();
        $user = $authUserModel->where('email', $data->email)->first();
        if (!$user || !password_verify($data->password, $user['password'])) {
            return $this->failUnauthorized('Invalid credentials');
        }
        $key = getenv('JWT_SECRET') ?: 'supersecretkey';
        $payload = [
            'sub' => $user['id'],
            'email' => $user['email'],
            'iat' => time(),
            'exp' => time() + 3600
        ];
        $token = JWT::encode($payload, $key, 'HS256');
        return $this->respond(['token' => $token]);
    }
}
