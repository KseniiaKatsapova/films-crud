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
            <input type="text" name="title">
        </p>
        <p>
            <label>Beschrijving:</label><br>
            <textarea name="description"></textarea>
        </p>
        <p>
            <label>Regisseur:</label><br>
            <input type="text" name="director">
        </p>
        <p>
            <label>Genre:</label><br>
            <input type="text" name="genre">
        </p>
        <p>
            <label>Jaar van uitgave:</label><br>
            <input type="number" name="release_year">
        </p>
        <p>
            <label>Duur (minuten):</label><br>
            <input type="number" name="duration_minutes">
        </p>
        <p>
            <label>Beoordeling (0-10):</label><br>
            <input type="number" name="rating" step="0.1" min="0" max="10">
        </p>
        <button type="submit">Opslaan</button>
    </form>
</body>
</html>