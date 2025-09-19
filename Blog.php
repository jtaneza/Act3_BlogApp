<?php

class Blog
{
    private $conn;
    private $table = 'posts';

    public function __construct($db)
    {
        $this->conn = $db;
    }

    public function getPosts()
    {
        $query = "SELECT p.id, p.title, p.content, p.image, c.name as category, p.created_at FROM " . $this->table . " p JOIN categories c ON p.category = c.id ORDER BY p.created_at DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getCategories()
    {
        $query = "SELECT * FROM categories ORDER BY name ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getPostById($id)
    {
        $query = "SELECT p.id, p.title, p.content, p.image, p.category, c.name as category_name FROM " . $this->table . " p JOIN categories c ON p.category = c.id WHERE p.id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }


    public function createPost($title, $content, $category, $image)
    {
        $query = "INSERT INTO " . $this->table . " (title, content, category, image) VALUES (?, ?, ?, ?)";
        $stmt = $this->conn->prepare($query);
        if ($stmt->execute([$title, $content, $category, $image])) {
            return true;
        }
        return false;
    }

    public function updatePost($id, $title, $content, $category, $image)
    {
        $query = "UPDATE " . $this->table . " SET title = ?, content = ?, category = ?, image = ? WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        if ($stmt->execute([$title, $content, $category, $image, $id])) {
            return true;
        }
        return false;
    }

    public function deletePost($id)
    {
        $query = "DELETE FROM " . $this->table . " WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        if ($stmt->execute([$id])) {
            return true;
        }
        return false;
    }
}
