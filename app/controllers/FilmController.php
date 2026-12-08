<?php

require_once __DIR__ . '/../models/Film.php';

class FilmController
{
    // Показывает список фильмов
    public function index()
    {
        $film = new Film();
        $films = $film->getAll();
        require __DIR__ . '/../views/films/index.php';
    }

    // Показывает форму
    public function create($errors = [], $old = [])
    {
        require __DIR__ . '/../views/films/create.php';
    }

    // Проверяет и сохраняет данные из формы
    public function store()
    {
        $old = $_POST;
        $errors = [];

        if (trim($_POST['title']) === '') {
            $errors['title'] = 'Vul een titel in.';
        }
        if (trim($_POST['director']) === '') {
            $errors['director'] = 'Vul een regisseur in.';
        }
        if (trim($_POST['genre']) === '') {
            $errors['genre'] = 'Vul een genre in.';
        }
        if ($_POST['release_year'] === '') {
            $errors['release_year'] = 'Vul een jaar in.';
        }
        if ($_POST['duration_minutes'] === '') {
            $errors['duration_minutes'] = 'Vul de duur in.';
        }

        // Есть ошибки: показываем форму снова и ничего не сохраняем
        if (!empty($errors)) {
            $this->create($errors, $old);
            return;
        }

        // Пустые необязательные поля превращаем в NULL
        $description = $_POST['description'] === '' ? null : $_POST['description'];
        $rating = $_POST['rating'] === '' ? null : $_POST['rating'];

        $film = new Film();
        $film->create(
            $_POST['title'],
            $description,
            $_POST['director'],
            $_POST['genre'],
            $_POST['release_year'],
            $_POST['duration_minutes'],
            $rating
        );

        echo "Film is toegevoegd!";
        echo '<p><a href="index.php?action=create">Nog een film toevoegen</a></p>';
        echo '<p><a href="index.php">Terug naar het overzicht</a></p>';
            }
}