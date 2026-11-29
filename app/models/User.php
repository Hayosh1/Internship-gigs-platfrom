<?php
class User
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    public function getAllUsers()
    {
        $result = $this->db->query("SELECT * FROM users ORDER BY id DESC");
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getById($id)
    {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function updateProfile($id, $firstName, $lastName, $email, $phone, $companyName, $profileImage)
    {
        $stmt = $this->db->prepare(
            "UPDATE users
             SET first_name = ?, last_name = ?, email = ?, phone = ?, company_name = ?, profile_image = ?
             WHERE id = ?"
        );
        $stmt->bind_param("ssssssi", $firstName, $lastName, $email, $phone, $companyName, $profileImage, $id);
        return $stmt->execute();
    }

    // True if another user already uses this email
    public function emailExists($email, $exceptId)
    {
        $stmt = $this->db->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
        $stmt->bind_param("si", $email, $exceptId);
        $stmt->execute();
        return $stmt->get_result()->num_rows > 0;
    }

    public function updatePassword($id, $hash)
    {
        $stmt = $this->db->prepare("UPDATE users SET password = ? WHERE id = ?");
        $stmt->bind_param("si", $hash, $id);
        return $stmt->execute();
    }
}
