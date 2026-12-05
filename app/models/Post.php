<?php
class Post
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    
    public function getByCompany($companyId, $onlyApproved = false)
    {
        $sql = "SELECT posts.*, COUNT(proposals.id) AS proposal_count
                FROM posts
                LEFT JOIN proposals ON proposals.post_id = posts.id
                WHERE posts.company_id = ?";

        if ($onlyApproved) {
            $sql .= " AND posts.status = 'approved'";
        }

        $sql .= " GROUP BY posts.id ORDER BY posts.created_at DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("i", $companyId);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function search($keyword, $date = '', $companyId = 0)
    {
        if ($companyId <= 0) {
            return $this->getApproved($keyword, $date);
        }

        $like = "%" . $keyword . "%";
        $stmt = $this->db->prepare(
            "SELECT posts.*, COUNT(proposals.id) AS proposal_count
             FROM posts
             LEFT JOIN proposals ON proposals.post_id = posts.id
             WHERE posts.company_id = ? AND (posts.title LIKE ? OR posts.description LIKE ?)
             GROUP BY posts.id
             ORDER BY posts.created_at DESC"
        );
        $stmt->bind_param("iss", $companyId, $like, $like);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function getById($id)
    {
        $stmt = $this->db->prepare("SELECT * FROM posts WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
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

    
    public function updateStatus($id, $status)
    {
        if (!in_array($status, ['pending', 'approved', 'rejected', 'closed'])) {
            return false;
        }
        $stmt = $this->db->prepare("UPDATE posts SET status = ? WHERE id = ?");
        $stmt->bind_param("si", $status, $id);
        return $stmt->execute();
    }

    
    public function removeFromWall($id)
    {
        return $this->updateStatus($id, 'closed');
    }
	public function getApproved($keyword = '', $date = '')
    {
        $sql = "SELECT posts.*, users.company_name,
                       (SELECT COUNT(*) FROM proposals WHERE proposals.post_id = posts.id) AS proposal_count
                FROM posts
                JOIN users ON users.id = posts.company_id
                WHERE posts.status = 'approved'";
        $types = "";
        $params = [];

        if ($keyword !== '') {
            $sql .= " AND (posts.title LIKE ? OR users.company_name LIKE ?)";
            $types .= "ss";
            $params[] = "%$keyword%";
            $params[] = "%$keyword%";
        }

        if ($date !== '') {
            $sql .= " AND DATE(posts.created_at) = ?";
            $types .= "s";
            $params[] = $date;
        }
		$sql .= " ORDER BY posts.created_at DESC";

        $stmt = $this->db->prepare($sql);
        if ($params) {
            $stmt->bind_param($types, ...$params);
        }
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }
<<<<<<< HEAD
	public function getAllPosts()
{
    $stmt = $this->db->prepare(
        "SELECT * FROM posts ORDER BY created_at DESC"
    );

    $stmt->execute();

    return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}
=======
>>>>>>> c5948b02f5ab742245608737eacc380e1f3a6add
}
