<?php
/**
 * User Model
 * Handles all user-related database operations
 */

require_once ROOT_PATH . '/core/Model.php';

class User extends Model {
    protected $table = 'users';

    /**
     * Find user by email
     * @param string $email
     * @return array|false
     */
    public function findByEmail($email) {
        return $this->findBy('email', $email);
    }

    /**
     * Find user by username
     * @param string $username
     * @return array|false
     */
    public function findByUsername($username) {
        return $this->findBy('username', $username);
    }

    /**
     * Create new user with hashed password
     * @param array $data
     * @return int User ID
     */
    public function register($data) {
        $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
        return $this->create($data);
    }

    /**
     * Verify user credentials
     * @param string $username
     * @param string $password
     * @return array|false User data or false
     */
    public function authenticate($username, $password) {
        $user = $this->findByUsername($username);
        
        if ($user && password_verify($password, $user['password'])) {
            return $user;
        }
        
        return false;
    }

    /**
     * Update user profile
     * @param int $userId
     * @param array $data
     * @return bool
     */
    public function updateProfile($userId, $data) {
        return $this->update($userId, $data);
    }

    /**
     * Update last seen timestamp
     * @param int $userId
     * @return bool
     */
    public function updateLastSeen($userId) {
        $sql = "UPDATE {$this->table} SET last_seen = NOW() WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$userId]);
    }

    /**
     * Get all users except current user
     * @param int $currentUserId
     * @return array
     */
    public function getAllExceptCurrent($currentUserId) {
        $sql = "SELECT id, username, full_name, profile_picture, last_seen 
                FROM {$this->table} 
                WHERE id != ? 
                ORDER BY full_name ASC";
        return $this->query($sql, [$currentUserId]);
    }

    /**
     * Search users by name or username
     * @param string $searchTerm
     * @param int $currentUserId
     * @return array
     */
    public function search($searchTerm, $currentUserId) {
        $sql = "SELECT id, username, full_name, profile_picture, last_seen 
                FROM {$this->table} 
                WHERE id != ? 
                AND (full_name LIKE ? OR username LIKE ?)
                ORDER BY full_name ASC";
        $term = "%{$searchTerm}%";
        return $this->query($sql, [$currentUserId, $term, $term]);
    }
}
