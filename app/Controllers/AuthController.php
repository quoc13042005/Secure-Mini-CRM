<?php
class AuthController {
    public function __construct(private AuthService $authService) {}
    
    public function login(): void {
        if (!empty($_SESSION['user_id'])) redirect('/dashboard');
        render('auth/login', ['title' => 'Login', 'errors' => []], 'layouts/main');
    }
    
    public function handleLogin(): void {
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        
        $user = $this->authService->attemptLogin($email, $password);
        if (!$user) {
            render('auth/login', [
                'title' => 'Login',
                'errors' => ['general' => 'Email hoặc mật khẩu không đúng.'],
                'old' => ['email' => $email]
            ]);
            return;
        }
        
        session_regenerate_id(true);
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['last_activity'] = time();
        
        flash('success', 'Đăng nhập thành công.');
        redirect('/dashboard');
    }
    
    public function logout(): void {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params["path"], $params["domain"],
                $params["secure"], $params["httponly"]
            );
        }
        session_destroy();
        redirect('/login');
    }
}