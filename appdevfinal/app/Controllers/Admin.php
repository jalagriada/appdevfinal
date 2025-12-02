<?php

namespace App\Controllers;

use App\Models\AdminModel;
use App\Models\UserModel;

class Admin extends BaseController
{
    protected $adminModel;
    protected $userModel;
    
    public function __construct()
    {
        $this->adminModel = new AdminModel();
        $this->userModel = new UserModel();
        helper(['form', 'url']);
    }
    
    public function login()
    {
        // If already logged in, redirect to chat
        if (session()->get('admin_logged_in') || session()->get('user_logged_in')) {
            return redirect()->to(base_url('chat'));
        }
        
        return view('login');
    }

    public function register()
    {
        // If already logged in, redirect to chat
        if (session()->get('admin_logged_in') || session()->get('user_logged_in')) {
            return redirect()->to(base_url('chat'));
        }

        return view('register');
    }

    public function processRegister()
    {
        $username = trim($this->request->getPost('username'));
        $password = $this->request->getPost('password');
        $passwordConfirm = $this->request->getPost('password_confirm');

        if (empty($username) || empty($password) || empty($passwordConfirm)) {
            session()->setFlashdata('error', 'Please fill all fields');
            return redirect()->to(base_url('admin/register'))->withInput();
        }

        if ($password !== $passwordConfirm) {
            session()->setFlashdata('error', 'Passwords do not match');
            return redirect()->to(base_url('admin/register'))->withInput();
        }

        // Check username uniqueness across users and admins
        $existsUser = $this->userModel->where('username', $username)->first();
        $existsAdmin = $this->adminModel->where('username', $username)->first();
        if ($existsUser || $existsAdmin) {
            session()->setFlashdata('error', 'Username already taken');
            return redirect()->to(base_url('admin/register'))->withInput();
        }

        $data = [
            'username' => $username,
            'password' => password_hash($password, PASSWORD_DEFAULT),
            'created_at' => date('Y-m-d H:i:s')
        ];

        $this->userModel->insert($data);

        session()->setFlashdata('success', 'Registration successful. You can now login.');
        return redirect()->to(base_url('admin/login'));
    }
    
    public function processLogin()
    {
        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');
        // First try admin
        $admin = $this->adminModel->where('username', $username)->first();
        if ($admin && password_verify($password, $admin['password'])) {
            $sessionData = [
                'admin_logged_in' => true,
                'admin_username' => $admin['username'],
                'login_time' => time()
            ];
            session()->set($sessionData);
            $this->adminModel->update($admin['id'], ['last_login' => date('Y-m-d H:i:s')]);
            return redirect()->to(base_url('chat'));
        }

        // Then try users
        $user = $this->userModel->where('username', $username)->first();
        if ($user && password_verify($password, $user['password'])) {
            $sessionData = [
                'user_logged_in' => true,
                'user_username' => $user['username'],
                'login_time' => time()
            ];
            session()->set($sessionData);
            return redirect()->to(base_url('chat'));
        }

        session()->setFlashdata('error', 'Invalid username or password');
        return redirect()->to(base_url('admin/login'));
    }
    
    public function logout()
    {
        session()->destroy();
        return redirect()->to(base_url('admin/login'));
    }
    
    public function checkSession()
    {
        if (!session()->get('admin_logged_in')) {
            return $this->response->setJSON(['valid' => false]);
        }
        
        return $this->response->setJSON(['valid' => true]);
    }
}