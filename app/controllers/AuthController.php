<?php

require_once __DIR__ . '/../models/User.php';

class AuthController
{
    private $user;

    public function __construct($conn)
    {
        $this->user = new User($conn);
    }

    public function showLogin()
    {
        $error = '';
        include __DIR__ . '/../views/auth/login.php';
    }

    public function login()
    {
        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';

        $error = '';
        $user = $this->user->findByEmail($email);

        if (!$user || !password_verify((string)$password, (string)$user['password'])) {
            $error = 'Invalid email or password';
            include __DIR__ . '/../views/auth/login.php';
            return;
        }

        $_SESSION['user_id'] = (int)$user['id'];
        $_SESSION['user_name'] = (string)$user['name'];

        header('Location: ' . BASE_URL . '/');
        exit;
    }

    public function showRegister()
    {
        $error = '';
        include __DIR__ . '/../views/auth/register.php';
    }

    public function register()
    {
        $name = $_POST['name'] ?? '';
        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';

        $error = '';

        if (trim((string)$name) === '' || trim((string)$email) === '' || (string)$password === '') {
            $error = 'All fields are required';
            include __DIR__ . '/../views/auth/register.php';
            return;
        }

        if ($this->user->findByEmail($email)) {
            $error = 'Email already exists';
            include __DIR__ . '/../views/auth/register.php';
            return;
        }

        $userId = $this->user->create($name, $email, $password);
        $_SESSION['user_id'] = (int)$userId;
        $_SESSION['user_name'] = (string)$name;

        header('Location: ' . BASE_URL . '/');
        exit;
    }

    public function logout()
    {
        unset($_SESSION['user_id'], $_SESSION['user_name']);
        header('Location: ' . BASE_URL . '/login');
        exit;
    }
}
