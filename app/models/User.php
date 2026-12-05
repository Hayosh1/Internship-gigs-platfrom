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

    public function searchUsers($keyword)
    {
        $like = "%" . $keyword . "%";
        $stmt = $this->db->prepare(
            "SELECT * FROM users
             WHERE first_name LIKE ? OR last_name LIKE ? OR username LIKE ?
                   OR email LIKE ? OR role LIKE ? OR company_name LIKE ?
             ORDER BY id DESC"
        );
        $stmt->bind_param("ssssss", $like, $like, $like, $like, $like, $like);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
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
		
<<<<<<< HEAD
=======
    }
	public function getByUsername($username)
    {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }
    
    public function usernameExists($username)
    {
        $stmt = $this->db->prepare("SELECT id FROM users WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        return $stmt->get_result()->num_rows > 0;
    }

    
    public function create($firstName, $lastName, $email, $phone, $username, $passwordHash, $role, $companyName)
    {
        $stmt = $this->db->prepare(
            "INSERT INTO users (first_name, last_name, email, phone, username, password, role, company_name)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
        );
        $stmt->bind_param("ssssssss", $firstName, $lastName, $email, $phone, $username, $passwordHash, $role, $companyName);
        if (!$stmt->execute()) {
            return false;
        }
        return $this->db->insert_id;
>>>>>>> c5948b02f5ab742245608737eacc380e1f3a6add
    }
	public function getByUsername($username)
    {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }
    
    public function usernameExists($username)
    {
        $stmt = $this->db->prepare("SELECT id FROM users WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        return $stmt->get_result()->num_rows > 0;
    }

    
    public function create($firstName, $lastName, $email, $phone, $username, $passwordHash, $role, $companyName, $profileImage = null)
    {
        $stmt = $this->db->prepare(
            "INSERT INTO users (first_name, last_name, email, phone, username, password, role, company_name, profile_image)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)"
        );
        $stmt->bind_param("sssssssss", $firstName, $lastName, $email, $phone, $username, $passwordHash, $role, $companyName, $profileImage);
        if (!$stmt->execute()) {
            return false;
        }
        return $this->db->insert_id;
    }


public function updateRole($id, $role)

{

    $stmt = $this->db->prepare(

        "UPDATE users SET role = ? WHERE id = ?"

    );

    $stmt->bind_param("si", $role, $id);

    return $stmt->execute();

}



public function deleteUser($id)
{
    $stmt = $this->db->prepare(
        "DELETE FROM users WHERE id = ?"
    );

    $stmt->bind_param("i", $id);

    return $stmt->execute();
}
}








