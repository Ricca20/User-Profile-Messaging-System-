<?php
/**
 * Profile Controller
 * Handles user profile viewing and editing
 */

require_once ROOT_PATH . '/core/Controller.php';

class ProfileController extends Controller {
    private $userModel;

    public function __construct() {
        $this->userModel = $this->model('User');
    }

    /**
     * Show user profile
     */
    public function show() {
        $this->requireAuth();
        
        $user = $this->userModel->find($this->getUserId());
        
        if (!$user) {
            $_SESSION['errors'] = ['profile' => 'User not found'];
            $this->redirect('/messages');
        }

        $this->view('profile/show', ['user' => $user]);
    }

    /**
     * Show edit profile page
     */
    public function edit() {
        $this->requireAuth();
        
        $user = $this->userModel->find($this->getUserId());
        
        if (!$user) {
            $_SESSION['errors'] = ['profile' => 'User not found'];
            $this->redirect('/messages');
        }

        $this->view('profile/edit', ['user' => $user]);
    }

    /**
     * Handle profile update
     */
    public function update() {
        $this->requireAuth();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/profile/edit');
        }

        $userId = $this->getUserId();
        $user = $this->userModel->find($userId);

        if (!$user) {
            $_SESSION['errors'] = ['profile' => 'User not found'];
            $this->redirect('/messages');
        }

        // Validate input
        $errors = $this->validate($_POST, [
            'full_name' => 'required|min:2|max:100',
            'email' => 'required|email',
            'phone' => 'max:20'
        ]);

        // Check if email is taken by another user
        $existingUser = $this->userModel->findByEmail($_POST['email']);
        if ($existingUser && $existingUser['id'] != $userId) {
            $errors['email'] = 'Email already taken by another user';
        }

        if (!empty($errors)) {
            $_SESSION['errors'] = $errors;
            $_SESSION['old'] = $_POST;
            $this->redirect('/profile/edit');
        }

        // Prepare update data
        $updateData = [
            'full_name' => $_POST['full_name'],
            'email' => $_POST['email'],
            'phone' => $_POST['phone'] ?? null
        ];

        // Handle profile picture upload
        if (isset($_FILES['profile_picture']) && $_FILES['profile_picture']['error'] === UPLOAD_ERR_OK) {
            $uploadResult = $this->handleProfilePictureUpload($_FILES['profile_picture']);
            
            if ($uploadResult['success']) {
                // Delete old profile picture if exists
                if (!empty($user['profile_picture'])) {
                    $oldPicturePath = PROFILE_UPLOAD_PATH . '/' . $user['profile_picture'];
                    if (file_exists($oldPicturePath)) {
                        unlink($oldPicturePath);
                    }
                }
                
                $updateData['profile_picture'] = $uploadResult['filename'];
            } else {
                $_SESSION['errors'] = ['profile_picture' => $uploadResult['error']];
                $_SESSION['old'] = $_POST;
                $this->redirect('/profile/edit');
            }
        }

        // Update profile
        if ($this->userModel->updateProfile($userId, $updateData)) {
            // Update session data
            $_SESSION['full_name'] = $updateData['full_name'];
            if (isset($updateData['profile_picture'])) {
                $_SESSION['profile_picture'] = $updateData['profile_picture'];
            }

            $_SESSION['success'] = 'Profile updated successfully!';
            $this->redirect('/profile');
        } else {
            $_SESSION['errors'] = ['profile' => 'Failed to update profile'];
            $_SESSION['old'] = $_POST;
            $this->redirect('/profile/edit');
        }
    }

    /**
     * Handle profile picture upload
     * @param array $file
     * @return array
     */
    private function handleProfilePictureUpload($file) {
        // Check file size
        if ($file['size'] > MAX_FILE_SIZE) {
            return [
                'success' => false,
                'error' => 'File size must not exceed ' . (MAX_FILE_SIZE / 1024 / 1024) . 'MB'
            ];
        }

        // Check file type
        $fileExtension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if (!in_array($fileExtension, ALLOWED_IMAGE_TYPES)) {
            return [
                'success' => false,
                'error' => 'Invalid file type. Allowed: ' . implode(', ', ALLOWED_IMAGE_TYPES)
            ];
        }

        // Validate image
        $imageInfo = getimagesize($file['tmp_name']);
        if (!$imageInfo) {
            return [
                'success' => false,
                'error' => 'Invalid image file'
            ];
        }

        // Generate unique filename
        $filename = uniqid('profile_') . '_' . time() . '.' . $fileExtension;
        $destination = PROFILE_UPLOAD_PATH . '/' . $filename;

        // Create upload directory if not exists
        if (!is_dir(PROFILE_UPLOAD_PATH)) {
            mkdir(PROFILE_UPLOAD_PATH, 0755, true);
        }

        // Move uploaded file
        if (move_uploaded_file($file['tmp_name'], $destination)) {
            // Optional: Resize image
            $this->resizeImage($destination, 400, 400);
            
            return [
                'success' => true,
                'filename' => $filename
            ];
        }

        return [
            'success' => false,
            'error' => 'Failed to upload file'
        ];
    }

    /**
     * Resize and compress image
     * @param string $filepath
     * @param int $maxWidth
     * @param int $maxHeight
     */
    private function resizeImage($filepath, $maxWidth, $maxHeight) {
        list($width, $height, $type) = getimagesize($filepath);

        // Calculate new dimensions
        $ratio = min($maxWidth / $width, $maxHeight / $height);
        $newWidth = (int)($width * $ratio);
        $newHeight = (int)($height * $ratio);

        // Create image resource based on type
        switch ($type) {
            case IMAGETYPE_JPEG:
                $source = imagecreatefromjpeg($filepath);
                break;
            case IMAGETYPE_PNG:
                $source = imagecreatefrompng($filepath);
                break;
            case IMAGETYPE_GIF:
                $source = imagecreatefromgif($filepath);
                break;
            default:
                return;
        }

        // Create new image
        $destination = imagecreatetruecolor($newWidth, $newHeight);
        
        // Preserve transparency for PNG and GIF
        if ($type == IMAGETYPE_PNG || $type == IMAGETYPE_GIF) {
            imagealphablending($destination, false);
            imagesavealpha($destination, true);
        }

        // Resize
        imagecopyresampled($destination, $source, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);

        // Save based on type
        switch ($type) {
            case IMAGETYPE_JPEG:
                imagejpeg($destination, $filepath, 85);
                break;
            case IMAGETYPE_PNG:
                imagepng($destination, $filepath, 8);
                break;
            case IMAGETYPE_GIF:
                imagegif($destination, $filepath);
                break;
        }
    }
}
