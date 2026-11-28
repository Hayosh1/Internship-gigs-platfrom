<?php
class Post
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    public function getByCompany($companyId)
    {
        $stmt = $this->db->prepare("SELECT * FROM posts WHERE company_id = ? ORDER BY created_at DESC");
        $stmt->bind_param("i", $companyId);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }
        public function create($companyId, $title, $gigType, $budget, $description)
    {
        $stmt = $this->db->prepare(
            "INSERT INTO posts (company_id, title, gig_type, budget, description, status)
             VALUES (?, ?, ?, ?, ?, 'pending')"
        );
        $stmt->bind_param("issds", $companyId, $title, $gigType, $budget, $description);
        return $stmt->execute();
    }
        public function getById($id)
    {
        $stmt = $this->db->prepare("SELECT * FROM posts WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    // Closing a post removes it from the wall
    public function close($id)
    {
        $stmt = $this->db->prepare("UPDATE posts SET status = 'closed' WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
        public function update($id, $title, $gigType, $budget, $description)
    {
        $stmt = $this->db->prepare(
            "UPDATE posts SET title = ?, gig_type = ?, budget = ?, description = ? WHERE id = ?"
        );
        $stmt->bind_param("ssdsi", $title, $gigType, $budget, $description, $id);
        return $stmt->execute();
    }

    public function delete($id)
    {
        $stmt = $this->db->prepare("DELETE FROM posts WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}