<?php
/**
 * Base Controller Class
 * Provides common functionality for all controllers
 */

class Controller {
    
    /**
     * Load and render view
     * @param string $view
     * @param array $data
     */
    protected function view($view, $data = []) {
        extract($data);
        
        $viewFile = ROOT_PATH . '/views/' . $view . '.php';
        
        if (file_exists($viewFile)) {
            require_once $viewFile;
        } else {
            die("View not found: {$view}");
        }
    }

    /**
     * Load model
     * @param string $model
     * @return object
     */
    protected function model($model) {
        $modelFile = ROOT_PATH . '/models/' . $model . '.php';
        
        if (file_exists($modelFile)) {
            require_once $modelFile;
            return new $model();
        } else {
            die("Model not found: {$model}");
        }
    }

    /**
     * Redirect to URL
     * @param string $url
     */
    protected function redirect($url) {
        header("Location: " . $url);
        exit;
    }

    /**
     * Return JSON response
     * @param mixed $data
     * @param int $statusCode
     */
    protected function json($data, $statusCode = 200) {
        http_response_code($statusCode);
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }

    /**
     * Check if user is authenticated
     * @return bool
     */
    protected function isAuthenticated() {
        return isset($_SESSION['user_id']);
    }

    /**
     * Get current user ID
     * @return int|null
     */
    protected function getUserId() {
        return $_SESSION['user_id'] ?? null;
    }

    /**
     * Require authentication (redirect if not logged in)
     */
    protected function requireAuth() {
        if (!$this->isAuthenticated()) {
            $this->redirect('/login');
        }
    }

    /**
     * Validate input data
     * @param array $data
     * @param array $rules
     * @return array Errors array
     */
    protected function validate($data, $rules) {
        $errors = [];

        foreach ($rules as $field => $ruleString) {
            $ruleArray = explode('|', $ruleString);
            
            foreach ($ruleArray as $rule) {
                $ruleName = $rule;
                $ruleValue = null;

                if (strpos($rule, ':') !== false) {
                    list($ruleName, $ruleValue) = explode(':', $rule);
                }

                switch ($ruleName) {
                    case 'required':
                        if (empty($data[$field])) {
                            $errors[$field] = ucfirst(str_replace('_', ' ', $field)) . " is required";
                        }
                        break;
                    
                    case 'email':
                        if (!empty($data[$field]) && !filter_var($data[$field], FILTER_VALIDATE_EMAIL)) {
                            $errors[$field] = "Invalid email format";
                        }
                        break;
                    
                    case 'min':
                        if (!empty($data[$field]) && strlen($data[$field]) < $ruleValue) {
                            $errors[$field] = ucfirst(str_replace('_', ' ', $field)) . " must be at least {$ruleValue} characters";
                        }
                        break;
                    
                    case 'max':
                        if (!empty($data[$field]) && strlen($data[$field]) > $ruleValue) {
                            $errors[$field] = ucfirst(str_replace('_', ' ', $field)) . " must not exceed {$ruleValue} characters";
                        }
                        break;
                    
                    case 'match':
                        if (!empty($data[$field]) && $data[$field] !== $data[$ruleValue]) {
                            $errors[$field] = ucfirst(str_replace('_', ' ', $field)) . " does not match";
                        }
                        break;
                }
            }
        }

        return $errors;
    }
}
