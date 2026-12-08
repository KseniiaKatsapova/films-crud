<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <title>Film toevoegen</title>
</head>
<body>
    <h1>Nieuwe film toevoegen</h1>

    <form method="POST" action="index.php?action=store">
        <p>
            <label>Titel:</label><br>
            <input type="text" name="title" value="<?= htmlspecialchars($old['title'] ?? '') ?>">
            <span style="color:red"><?= $errors['title'] ?? '' ?></span>
        </p>
        <p>
            <label>Beschrijving:</label><br>
            <textarea name="description"><?= htmlspecialchars($old['description'] ?? '') ?></textarea>
        </p>
        <p>
            <label>Regisseur:</label><br>
            <input type="text" name="director" value="<?= htmlspecialchars($old['director'] ?? '') ?>">
            <span style="color:red"><?= $errors['director'] ?? '' ?></span>
        </p>
        <p>
            <label>Genre:</label><br>
            <input type="text" name="genre" value="<?= htmlspecialchars($old['genre'] ?? '') ?>">
            <span style="color:red"><?= $errors['genre'] ?? '' ?></span>
        </p>
        <p>
            <label>Jaar van uitgave:</label><br>
            <input type="number" name="release_year" value="<?= htmlspecialchars($old['release_year'] ?? '') ?>">
            <span style="color:red"><?= $errors['release_year'] ?? '' ?></span>
        </p>
        <p>
            <label>Duur (minuten):</label><br>
            <input type="number" name="duration_minutes" value="<?= htmlspecialchars($old['duration_minutes'] ?? '') ?>">
            <span style="color:red"><?= $errors['duration_minutes'] ?? '' ?></span>
        </p>
        <p>
            <label>Beoordeling (0-10):</label><br>
            <input type="number" name="rating" step="0.1" min="0" max="10" value="<?= htmlspecialchars($old['rating'] ?? '') ?>">
        </p>
        <button type="submit">Opslaan</button>
    </form>

    <p><a href="index.php">Terug naar het overzicht</a></p>
</body>
</html>