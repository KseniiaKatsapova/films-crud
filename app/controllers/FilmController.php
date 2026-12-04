<?php

require_once __DIR__ . '/../models/Film.php';

class FilmController
{
    // Показывает форму
    public function create()
    {
        require __DIR__ . '/../views/films/create.php';
    }

    // Сохраняет данные из формы
    public function store()
    {
        $title = $_POST['title'];
        $description = $_POST['description'];
        $director = $_POST['director'];
        $genre = $_POST['genre'];
        $release_year = $_POST['release_year'];
        $duration_minutes = $_POST['duration_minutes'];
        $rating = $_POST['rating'];

        // Пустые необязательные поля превращаем в NULL
        if ($description === '') {
            $description = null;
        }
        if ($rating === '') {
            $rating = null;
        }

        $film = new Film();
        $film->create($title, $description, $director, $genre, $release_year, $duration_minutes, $rating);

        echo "Film is toegevoegd!";
        echo '<p><a href="index.php?action=create">Nog een film toevoegen</a></p>';
    }
}