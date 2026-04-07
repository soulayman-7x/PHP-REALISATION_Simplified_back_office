<?php

class Article{
    private $conn;
    private $table = 'articles';

    public $id;
    public $title;
    public $content;
    public $author;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function All() {
            $sql = "SELECT 
                        {$this->table}.*, 
                        article_images.image_path,
                        article_images.alt_text
                    FROM {$this->table}
                    LEFT JOIN article_images
                        ON {$this->table}.id = article_images.article_id AND article_images.is_main = 1
                    ORDER BY {$this->table}.id DESC";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute();

            return $stmt->fetchAll(PDO::FETCH_ASSOC); 
    }

    public function create() {
        $sql = "INSERT INTO {$this->table} (title, content, author) VALUES (:title, :content, :author)";
        $stmt = $this->conn->prepare($sql);

        if (empty($this->author)) {
            $this->author = 'SOULAYMAN 7X';
        }

        if ($stmt->execute([
            'title' => $this->title,
            'content' => $this->content,
            'author' => $this->author
        ])) {
            return $this->conn->lastInsertId();
        }

        return false;
    }

    public function addImage($article_id, $image_path, $alt_text = '', $is_main = 1) {
        $sql = "INSERT INTO article_images (article_id, image_path, alt_text, is_main) VALUES
                (:article_id, :image_path, :alt_text, :is_main)";

        $stmt = $this->conn->prepare($sql);
                return $stmt->execute([
            'article_id' => $article_id,
            'image_path' => $image_path,
            'alt_text' => $alt_text,
            'is_main' => $is_main
        ]);
    }

    public function article_image($id) {
        $sql = "SELECT * FROM article_images WHERE article_id = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute(['id' => $id]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
        
    }

    public function findById($id) {
        $sql = "SELECT * FROM {$this->table} WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute(['id' => $id]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function update() {
        $sql = "UPDATE {$this->table} SET title = :title, content = :content, author = :author WHERE id = :id";
        $stmt = $this->conn->prepare($sql);

        if ($stmt->execute([
            'title' => $this->title,
            'content' => $this->content,
            'author' => $this->author,
            'id' => $this->id
        ])) {
            return true;
        }

        return false;
    }

    public function delete($id) {
        $sql = "DELETE FROM {$this->table} WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        
        if ($stmt->execute(['id' => $id])) {
            return true;
        }

        return false;
    }
}