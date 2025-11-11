<?php
// app/Controllers/AuthController.php

require_once __DIR__ . '/../Core/Controller.php';
require_once __DIR__ . '/../Models/UserModel.php';
require_once __DIR__ . '/../Helpers/AuthHelper.php';
require_once __DIR__ . '/../Helpers/Validation.php';
require_once __DIR__ . '/../Helpers/CSRFHelper.php';
require_once __DIR__ . '/../Helpers/FlashHelper.php';

class AuthController extends Controller {
    private $userModel;
    
    public function __construct() {
        $this->userModel = new UserModel();
    }
    
    public function login() {
        if (AuthHelper::check()) {
            $this->redirect('/dashboard');
        }
        
        $this->view('auth/login');
    }
    
    public function doLogin() {
        CSRFHelper::verify();
        
        $validator = new Validation($_POST);
        $validator->required('username', 'Username wajib diisi')
                  ->required('password', 'Password wajib diisi');
        
        if ($validator->fails()) {
            FlashHelper::set('error', $validator->firstError(), 'danger');
            $this->back();
        }
        
        $user = $this->userModel->findByUsername($_POST['username']);
        
        if (!$user || !password_verify($_POST['password'], $user['password'])) {
            FlashHelper::set('error', 'Username atau password salah', 'danger');
            $this->redirect('/auth/login');
        }
        
        AuthHelper::login($user);
        FlashHelper::set('success', 'Selamat datang, ' . $user['nama'], 'success');
        $this->redirect('/dashboard');
    }
    
    public function logout() {
        AuthHelper::logout();
        FlashHelper::set('success', 'Berhasil logout', 'success');
        $this->redirect('/auth/login');
    }
    
    public function register() {
        // Hanya untuk testing, di production sebaiknya disabled
        $this->view('auth/register');
    }
}
?>