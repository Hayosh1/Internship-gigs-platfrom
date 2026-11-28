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
}