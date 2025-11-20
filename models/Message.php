<?php
/**
 * Message Model
 * Handles all message-related database operations
 */

require_once ROOT_PATH . '/core/Model.php';

class Message extends Model {
    protected $table = 'messages';

    /**
     * Send a new message
     * @param int $senderId
     * @param int $receiverId
     * @param string $messageText
     * @param string|null $messageImage
     * @return int Message ID
     */
    public function send($senderId, $receiverId, $messageText, $messageImage = null) {
        $data = [
            'sender_id' => $senderId,
            'receiver_id' => $receiverId,
            'message_text' => $messageText,
            'message_image' => $messageImage
        ];
        return $this->create($data);
    }

    /**
     * Get conversation between two users
     * @param int $user1Id
     * @param int $user2Id
     * @param int $limit
     * @return array
     */
    public function getConversation($user1Id, $user2Id, $limit = 50) {
        $sql = "SELECT m.*, 
                       sender.username as sender_username,
                       sender.full_name as sender_name,
                       sender.profile_picture as sender_picture,
                       receiver.username as receiver_username,
                       receiver.full_name as receiver_name,
                       receiver.profile_picture as receiver_picture
                FROM {$this->table} m
                LEFT JOIN users sender ON m.sender_id = sender.id
                LEFT JOIN users receiver ON m.receiver_id = receiver.id
                WHERE (m.sender_id = ? AND m.receiver_id = ?) 
                   OR (m.sender_id = ? AND m.receiver_id = ?)
                ORDER BY m.created_at DESC
                LIMIT ?";
        
        $messages = $this->query($sql, [$user1Id, $user2Id, $user2Id, $user1Id, $limit]);
        return array_reverse($messages);
    }

    /**
     * Get latest messages for each conversation
     * @param int $userId
     * @return array
     */
    public function getConversationsList($userId) {
        $sql = "SELECT 
                    CASE 
                        WHEN m.sender_id = ? THEN m.receiver_id 
                        ELSE m.sender_id 
                    END as other_user_id,
                    u.username,
                    u.full_name,
                    u.profile_picture,
                    u.last_seen,
                    m.message_text as last_message,
                    m.message_image as last_message_image,
                    m.created_at as last_message_time,
                    m.sender_id as last_message_sender_id,
                    (SELECT COUNT(*) 
                     FROM messages 
                     WHERE sender_id = other_user_id 
                     AND receiver_id = ? 
                     AND is_seen = 0) as unseen_count
                FROM messages m
                INNER JOIN (
                    SELECT 
                        CASE 
                            WHEN sender_id = ? THEN receiver_id 
                            ELSE sender_id 
                        END as other_user,
                        MAX(created_at) as max_time
                    FROM messages
                    WHERE sender_id = ? OR receiver_id = ?
                    GROUP BY other_user
                ) latest ON (
                    (m.sender_id = ? AND m.receiver_id = latest.other_user) OR
                    (m.sender_id = latest.other_user AND m.receiver_id = ?)
                ) AND m.created_at = latest.max_time
                LEFT JOIN users u ON u.id = latest.other_user
                ORDER BY m.created_at DESC";
        
        return $this->query($sql, [$userId, $userId, $userId, $userId, $userId, $userId, $userId]);
    }

    /**
     * Mark messages as seen
     * @param int $senderId
     * @param int $receiverId
     * @return bool
     */
    public function markAsSeen($senderId, $receiverId) {
        $sql = "UPDATE {$this->table} 
                SET is_seen = 1, seen_at = NOW() 
                WHERE sender_id = ? AND receiver_id = ? AND is_seen = 0";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$senderId, $receiverId]);
    }

    /**
     * Get unseen message count
     * @param int $userId
     * @return int
     */
    public function getUnseenCount($userId) {
        $sql = "SELECT COUNT(*) as count 
                FROM {$this->table} 
                WHERE receiver_id = ? AND is_seen = 0";
        $result = $this->queryOne($sql, [$userId]);
        return $result['count'] ?? 0;
    }

    /**
     * Get unseen messages from specific user
     * @param int $senderId
     * @param int $receiverId
     * @return int
     */
    public function getUnseenFromUser($senderId, $receiverId) {
        $sql = "SELECT COUNT(*) as count 
                FROM {$this->table} 
                WHERE sender_id = ? AND receiver_id = ? AND is_seen = 0";
        $result = $this->queryOne($sql, [$senderId, $receiverId]);
        return $result['count'] ?? 0;
    }
}
