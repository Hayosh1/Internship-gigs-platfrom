<?php
class SavedPost
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    
    public function save($userId, $postId)
    {
        $stmt = $this->db->prepare("INSERT IGNORE INTO saved_posts (user_id, post_id) VALUES (?, ?)");
        $stmt->bind_param("ii", $userId, $postId);
        return $stmt->execute();
    }

    public function remove($userId, $postId)
    {
        $stmt = $this->db->prepare("DELETE FROM saved_posts WHERE user_id = ? AND post_id = ?");
        $stmt->bind_param("ii", $userId, $postId);
        return $stmt->execute();
    }

    
    public function getByUser($userId)
    {
        $stmt = $this->db->prepare(
            "SELECT posts.*, users.company_name,
                    (SELECT COUNT(*) FROM proposals WHERE proposals.post_id = posts.id) AS proposal_count
             FROM saved_posts
             JOIN posts ON posts.id = saved_posts.post_id
             JOIN users ON users.id = posts.company_id
             WHERE saved_posts.user_id = ? AND posts.status = 'approved'
             ORDER BY posts.created_at DESC"
        );
        $stmt->bind_param("i", $userId);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }
}