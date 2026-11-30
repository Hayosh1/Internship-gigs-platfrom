<?php
class Proposal
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    
    public function getByPost($postId)
    {
        $stmt = $this->db->prepare(
            "SELECT proposals.*, users.first_name, users.last_name, users.email
             FROM proposals
             JOIN users ON users.id = proposals.candidate_id
             WHERE proposals.post_id = ?
             ORDER BY proposals.submitted_at DESC"
        );
        $stmt->bind_param("i", $postId);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function getProposal($id)
    {
        $stmt = $this->db->prepare("SELECT * FROM proposals WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function accept($id)
    {
        return $this->setStatus($id, 'accepted');
    }

    public function reject($id)
    {
        return $this->setStatus($id, 'rejected');
    }

    private function setStatus($id, $status)
    {
        $stmt = $this->db->prepare("UPDATE proposals SET status = ? WHERE id = ?");
        $stmt->bind_param("si", $status, $id);
        return $stmt->execute();
    }
	    
    public function exists($postId, $candidateId)
    {
        $stmt = $this->db->prepare("SELECT id FROM proposals WHERE post_id = ? AND candidate_id = ?");
        $stmt->bind_param("ii", $postId, $candidateId);
        $stmt->execute();
        return $stmt->get_result()->num_rows > 0;
    }

    
    public function create($postId, $candidateId, $message)
    {
        $stmt = $this->db->prepare("INSERT INTO proposals (post_id, candidate_id, message) VALUES (?, ?, ?)");
        $stmt->bind_param("iis", $postId, $candidateId, $message);
        return $stmt->execute();
    }
}
