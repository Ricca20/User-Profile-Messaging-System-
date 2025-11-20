<?php
/**
 * Message Controller
 * Handles messaging functionality and AJAX requests
 */

require_once ROOT_PATH . '/core/Controller.php';

class MessageController extends Controller {
    private $messageModel;
    private $userModel;

    public function __construct() {
        $this->messageModel = $this->model('Message');
        $this->userModel = $this->model('User');
    }

    /**
     * Show messages page with conversation list
     */
    public function index() {
        $this->requireAuth();
        
        // Update last seen
        $this->userModel->updateLastSeen($this->getUserId());
        
        // Get conversation list
        $conversations = $this->messageModel->getConversationsList($this->getUserId());
        
        // Get all users for new conversation
        $allUsers = $this->userModel->getAllExceptCurrent($this->getUserId());
        
        $this->view('messages/index', [
            'conversations' => $conversations,
            'allUsers' => $allUsers
        ]);
    }

    /**
     * Get conversation with specific user (AJAX)
     */
    public function getConversation() {
        $this->requireAuth();

        if (!isset($_GET['user_id'])) {
            $this->json(['success' => false, 'error' => 'User ID required'], 400);
        }

        $userId = (int)$_GET['user_id'];
        $currentUserId = $this->getUserId();

        // Get conversation
        $messages = $this->messageModel->getConversation($currentUserId, $userId);
        // Ensure message_image is always present
        foreach ($messages as &$msg) {
            if (!isset($msg['message_image'])) {
                $msg['message_image'] = null;
            }
        }
        unset($msg);
        // Mark messages as seen
        $this->messageModel->markAsSeen($userId, $currentUserId);
        // Get other user info
        $otherUser = $this->userModel->find($userId);
        $this->json([
            'success' => true,
            'messages' => $messages,
            'user' => [
                'id' => $otherUser['id'],
                'username' => $otherUser['username'],
                'full_name' => $otherUser['full_name'],
                'profile_picture' => $otherUser['profile_picture'],
                'last_seen' => $otherUser['last_seen']
            ]
        ]);
    }

    /**
     * Send message (AJAX)
     */
    public function send() {
        $this->requireAuth();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->json(['success' => false, 'error' => 'Invalid request method'], 405);
        }

        $receiverId = (int)($_POST['receiver_id'] ?? 0);
        $messageText = trim($_POST['message_text'] ?? '');
        $senderId = $this->getUserId();

        // Validate
        if (!$receiverId) {
            $this->json(['success' => false, 'error' => 'Receiver ID required'], 400);
        }

        if (empty($messageText) && !isset($_FILES['message_image'])) {
            $this->json(['success' => false, 'error' => 'Message text or image required'], 400);
        }

        // Check if receiver exists
        $receiver = $this->userModel->find($receiverId);
        if (!$receiver) {
            $this->json(['success' => false, 'error' => 'Receiver not found'], 404);
        }

        $messageImage = null;

        // Handle image upload
        if (isset($_FILES['message_image']) && $_FILES['message_image']['error'] === UPLOAD_ERR_OK) {
            $uploadResult = $this->handleMessageImageUpload($_FILES['message_image']);
            
            if ($uploadResult['success']) {
                $messageImage = $uploadResult['filename'];
            } else {
                $this->json(['success' => false, 'error' => $uploadResult['error']], 400);
                return;
            }
        }

        // Send message
        $messageId = $this->messageModel->send($senderId, $receiverId, $messageText, $messageImage);

        if ($messageId) {
            // Get the sent message
            $message = $this->messageModel->find($messageId);
            
            $this->json([
                'success' => true,
                'message' => 'Message sent successfully',
                'data' => $message
            ]);
        } else {
            $this->json(['success' => false, 'error' => 'Failed to send message'], 500);
        }
    }

    /**
     * Get new messages (polling - AJAX)
     */
    public function getNewMessages() {
        $this->requireAuth();

        $userId = (int)($_GET['user_id'] ?? 0);
        $lastMessageId = (int)($_GET['last_message_id'] ?? 0);
        $currentUserId = $this->getUserId();

        if (!$userId) {
            $this->json(['success' => false, 'error' => 'User ID required'], 400);
        }

        // Get new messages
        $sql = "SELECT m.*, 
                       sender.username as sender_username,
                       sender.full_name as sender_name,
                       sender.profile_picture as sender_picture
                FROM messages m
                LEFT JOIN users sender ON m.sender_id = sender.id
                WHERE m.id > ? 
                AND ((m.sender_id = ? AND m.receiver_id = ?) 
                     OR (m.sender_id = ? AND m.receiver_id = ?))
                ORDER BY m.created_at ASC";
        
        $db = Database::getInstance()->getConnection();
        $stmt = $db->prepare($sql);
        $stmt->execute([$lastMessageId, $currentUserId, $userId, $userId, $currentUserId]);
        $newMessages = $stmt->fetchAll();
        // Ensure message_image is always present
        foreach ($newMessages as &$msg) {
            if (!isset($msg['message_image'])) {
                $msg['message_image'] = null;
            }
        }
        unset($msg);
        // Mark as seen if received from other user
        if (!empty($newMessages)) {
            $this->messageModel->markAsSeen($userId, $currentUserId);
        }
        $this->json([
            'success' => true,
            'messages' => $newMessages
        ]);
    }

    /**
     * Get unseen message count (AJAX)
     */
    public function getUnseenCount() {
        $this->requireAuth();

        $count = $this->messageModel->getUnseenCount($this->getUserId());

        $this->json([
            'success' => true,
            'count' => $count
        ]);
    }

    /**
     * Handle message image upload
     * @param array $file
     * @return array
     */
    private function handleMessageImageUpload($file) {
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
        $filename = uniqid('msg_') . '_' . time() . '.' . $fileExtension;
        $destination = MESSAGE_UPLOAD_PATH . '/' . $filename;

        // Create upload directory if not exists
        if (!is_dir(MESSAGE_UPLOAD_PATH)) {
            mkdir(MESSAGE_UPLOAD_PATH, 0755, true);
        }

        // Move uploaded file
        if (move_uploaded_file($file['tmp_name'], $destination)) {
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
}
