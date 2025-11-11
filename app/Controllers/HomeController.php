<?php
// app/Controllers/HomeController.php

class HomeController extends Controller {
    
    public function index() {
        if (AuthHelper::check()) {
            $this->redirect('/dashboard');
        }
        $this->redirect('/auth/login');
    }
}
?>

