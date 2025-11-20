<?php
/**
 * Authentication Controller
 * Handles user registration, login, and logout
 */

require_once ROOT_PATH . '/core/Controller.php';

class AuthController extends Controller {
    private $userModel;

    public function __construct() {
        $this->userModel = $this->model('User');
    }

    /**
     * Show login page
     */
    public function showLogin() {
        // Redirect if already logged in
        if ($this->isAuthenticated()) {
            $this->redirect('/messages');
        }
        
        $this->view('auth/login');
    }

    /**
     * Show registration page
     */
    public function showRegister() {
        // Redirect if already logged in
        if ($this->isAuthenticated()) {
            $this->redirect('/messages');
        }
        
        $this->view('auth/register');
    }

    /**
     * Handle login form submission
     */
    public function login() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/login');
        }

        $username = $_POST['username'] ?? '';
        $password = $_POST['password'] ?? '';

        // Validate input
        $errors = $this->validate($_POST, [
            'username' => 'required',
            'password' => 'required'
        ]);

        if (!empty($errors)) {
            $_SESSION['errors'] = $errors;
            $_SESSION['old'] = $_POST;
            $this->redirect('/login');
        }

        // Authenticate user
        $user = $this->userModel->authenticate($username, $password);

        if ($user) {
            // Set session variables
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['full_name'] = $user['full_name'];
            $_SESSION['profile_picture'] = $user['profile_picture'];
            
            // Update last seen
            $this->userModel->updateLastSeen($user['id']);
            
            $_SESSION['success'] = "Welcome back, {$user['full_name']}!";
            $this->redirect('/messages');
        } else {
            $_SESSION['errors'] = ['login' => 'Invalid username or password'];
            $_SESSION['old'] = $_POST;
            $this->redirect('/login');
        }
    }

    /**
     * Handle registration form submission
     */
    public function register() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/register');
        }

        // Validate input
        $errors = $this->validate($_POST, [
            'username' => 'required|min:3|max:50',
            'email' => 'required|email',
            'full_name' => 'required|min:2|max:100',
            'password' => 'required|min:6',
            'confirm_password' => 'required|match:password'
        ]);

        if (!empty($errors)) {
            $_SESSION['errors'] = $errors;
            $_SESSION['old'] = $_POST;
            $this->redirect('/register');
        }

        // Check if username already exists
        if ($this->userModel->findByUsername($_POST['username'])) {
            $_SESSION['errors'] = ['username' => 'Username already taken'];
            $_SESSION['old'] = $_POST;
            $this->redirect('/register');
        }

        // Check if email already exists
        if ($this->userModel->findByEmail($_POST['email'])) {
            $_SESSION['errors'] = ['email' => 'Email already registered'];
            $_SESSION['old'] = $_POST;
            $this->redirect('/register');
        }

        // Register user
        $userId = $this->userModel->register([
            'username' => $_POST['username'],
            'email' => $_POST['email'],
            'full_name' => $_POST['full_name'],
            'phone' => $_POST['phone'] ?? null,
            'password' => $_POST['password']
        ]);

        if ($userId) {
            $_SESSION['success'] = 'Registration successful! Please login.';
            $this->redirect('/login');
        } else {
            $_SESSION['errors'] = ['register' => 'Registration failed. Please try again.'];
            $_SESSION['old'] = $_POST;
            $this->redirect('/register');
        }
    }

    /**
     * Handle logout
     */
    public function logout() {
        // Update last seen before logout
        if ($this->isAuthenticated()) {
            $this->userModel->updateLastSeen($this->getUserId());
        }

        // Clear session
        session_destroy();
        $this->redirect('/login');
    }
}
