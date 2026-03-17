<?php

class User
{
    private $conn;

    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    public function findByEmail($email)
    {
        $stmt = $this->conn->prepare('SELECT * FROM users WHERE email=? LIMIT 1');
        $stmt->bind_param('s', $email);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function findById($id)
    {
        $id = (int)$id;
        $stmt = $this->conn->prepare('SELECT * FROM users WHERE id=? LIMIT 1');
        $stmt->bind_param('i', $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function create($name, $email, $passwordPlain)
    {
        $name = trim((string)$name);
        $email = trim((string)$email);
        $hash = password_hash((string)$passwordPlain, PASSWORD_BCRYPT);

        $stmt = $this->conn->prepare('INSERT INTO users (name,email,password) VALUES (?,?,?)');
        $stmt->bind_param('sss', $name, $email, $hash);
        $stmt->execute();

        return $stmt->insert_id;
    }
}
