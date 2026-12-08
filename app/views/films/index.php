<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <title>Films</title>
</head>
<body>
    <h1>Alle films</h1>

    <p><a href="index.php?action=create">Nieuwe film toevoegen</a></p>

    <?php if (empty($films)): ?>
        <p>Er zijn nog geen films toegevoegd.</p>
    <?php else: ?>
        <table border="1" cellpadding="6">
            <tr>
                <th>Titel</th>
                <th>Regisseur</th>
                <th>Genre</th>
                <th>Jaar</th>
                <th>Duur (min)</th>
                <th>Beoordeling</th>
            </tr>
            <?php foreach ($films as $film): ?>
                <tr>
                    <td><?= htmlspecialchars($film['title']) ?></td>
                    <td><?= htmlspecialchars($film['director']) ?></td>
                    <td><?= htmlspecialchars($film['genre']) ?></td>
                    <td><?= htmlspecialchars($film['release_year']) ?></td>
                    <td><?= htmlspecialchars($film['duration_minutes']) ?></td>
                    <td><?= htmlspecialchars($film['rating'] ?? '-') ?></td>
                </tr>
            <?php endforeach; ?>
        </table>
    <?php endif; ?>
</body>
</html>