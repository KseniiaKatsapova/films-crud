<?php

require_once __DIR__ . '/../../config/database.php';

class Film
{
    private $pdo;

    public function __construct()
    {
        $this->pdo = getDatabaseConnection();
    }

    public function create($title, $description, $director, $genre, $release_year, $duration_minutes, $rating)
    {
        $sql = "INSERT INTO films (title, description, director, genre, release_year, duration_minutes, rating)
                VALUES (:title, :description, :director, :genre, :release_year, :duration_minutes, :rating)";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            ':title' => $title,
            ':description' => $description,
            ':director' => $director,
            ':genre' => $genre,
            ':release_year' => $release_year,
            ':duration_minutes' => $duration_minutes,
            ':rating' => $rating,
               ]);
    }

    public function getAll()
    {
        $stmt = $this->pdo->query("SELECT * FROM films ORDER BY id");
        return $stmt->fetchAll();
    }
}