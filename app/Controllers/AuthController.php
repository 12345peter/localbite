<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Core\Auth;
use App\Models\User;

class AuthController extends Controller
{
    public function login(): void
    {
        $this->view('auth/login',['title'=>'Munkatársi bejelentkezés','csrf'=>$this->csrf()]);
    }

    public function authenticate(): void
    {
        $this->post();
        $email=filter_var(trim($_POST['email'] ?? ''),FILTER_VALIDATE_EMAIL);
        $password=(string)($_POST['password'] ?? '');
        $user=$email ? (new User())->findByEmail($email) : null;
        if (!$user || !password_verify($password,$user['password_hash'])) {
            $this->flash('error','Hibás e-mail cím vagy jelszó.');
            $this->redirect('login');
        }
        Auth::login($user);
        $this->redirect('staff');
    }

    public function logout(): void
    {
        $this->post();
        Auth::logout();
        $this->redirect('');
    }
}
