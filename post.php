<?php
class Post
{
    private $conn;
    private $table = 'posts';

    public $titre;
    public $contenu;
    public $auteur;

    public function __construct($db)
    {
        $this->conn = $db;
    }

    public function create()
    {
        $sql = "INSERT INTO {$this->table} (titre, contenu, auteur) VALUES (?, ?, ?)";
        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([
            $this->titre,
            $this->contenu,
            $this->auteur
        ]);
    }
}
