<?php

class AuthController
{
    private $userModel;

    public function __construct()
    {
        $this->userModel = new User();
    }

    public function login()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = $_POST['username'] ?? '';
            $password = $_POST['password'] ?? '';

            if (empty($username) || empty($password)) {
                $error = 'Vui lòng nhập đầy đủ thông tin';
            } else {
                $user = $this->userModel->authenticate($username, $password);
                if ($user) {
                    $_SESSION['user'] = $user;
                    header('Location: ' . BASE_URL);
                    exit;
                } else {
                    $error = 'Tên đăng nhập hoặc mật khẩu không đúng';
                }
            }
        }

        $title = 'Đăng nhập';
        $view = 'auth/login';
        require_once PATH_VIEW_MAIN;
    }

    public function register()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'username' => $_POST['username'] ?? '',
                'email' => $_POST['email'] ?? '',
                'password' => $_POST['password'] ?? '',
                'confirm_password' => $_POST['confirm_password'] ?? '',
                'full_name' => $_POST['full_name'] ?? '',
                'phone' => $_POST['phone'] ?? '',
                'address' => $_POST['address'] ?? ''
            ];

            $errors = $this->validateRegister($data);

            if (empty($errors)) {
                if ($this->userModel->create($data)) {
                    $success = 'Đăng ký thành công! Vui lòng đăng nhập.';
                } else {
                    $error = 'Có lỗi xảy ra, vui lòng thử lại';
                }
            } else {
                $error = implode('<br>', $errors);
            }
        }

        $title = 'Đăng ký';
        $view = 'auth/register';
        require_once PATH_VIEW_MAIN;
    }

    public function logout()
    {
        session_destroy();
        header('Location: ' . BASE_URL);
        exit;
    }

    private function validateRegister($data)
    {
        $errors = [];

        if (empty($data['username'])) {
            $errors[] = 'Tên đăng nhập không được để trống';
        } elseif (strlen($data['username']) < 3) {
            $errors[] = 'Tên đăng nhập phải có ít nhất 3 ký tự';
        } elseif ($this->userModel->getByUsername($data['username'])) {
            $errors[] = 'Tên đăng nhập đã tồn tại';
        }

        if (empty($data['email'])) {
            $errors[] = 'Email không được để trống';
        } elseif (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Email không hợp lệ';
        } elseif ($this->userModel->getByEmail($data['email'])) {
            $errors[] = 'Email đã tồn tại';
        }

        if (empty($data['password'])) {
            $errors[] = 'Mật khẩu không được để trống';
        } elseif (strlen($data['password']) < 6) {
            $errors[] = 'Mật khẩu phải có ít nhất 6 ký tự';
        }

        if ($data['password'] !== $data['confirm_password']) {
            $errors[] = 'Mật khẩu xác nhận không khớp';
        }

        if (empty($data['full_name'])) {
            $errors[] = 'Họ tên không được để trống';
        }

        return $errors;
    }
} 