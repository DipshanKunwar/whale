<?php
require 'connect.php';
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$error = '';

if (isset($_POST['addMovie'])) {
    try {
        $pdo->beginTransaction();

        $stmt = $pdo->prepare(
            "INSERT INTO films (filmName, genre) VALUES (:filmName, :genre)"
        );
        $stmt->execute([
            ':filmName' => trim($_POST['filmName']),
            ':genre' => trim($_POST['genre'])
        ]);

        $filmID = $pdo->lastInsertId();

        $stmt = $pdo->prepare(
            "INSERT INTO points (userID, filmID, points)
             VALUES (:userID, :filmID, :points)"
        );
        $stmt->execute([
            ':userID' => $_POST['userID'],
            ':filmID' => $filmID,
            ':points' => $_POST['points']
        ]);

        $pdo->commit();
        header("Location: index.php");
        exit();

    } catch (PDOException $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        error_log($e->getMessage());
        $error = 'Could not add the film.';
    }
}

$stmt = $pdo->query(
    "SELECT films.filmID, films.filmName, films.genre,
            points.userID, points.points
     FROM films
     LEFT JOIN points ON films.filmID = points.filmID
     ORDER BY films.filmID"
);
$films = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Films</title>
    <style>
        h1 { margin-bottom: 8px; }
        p { margin: 4px 0; }
        form { margin: 0; }
        table { border-collapse: collapse; margin-top: 8px; }
        th, td { padding: 4px 8px; }
    </style>
</head>
<body>
    <h1>Films</h1>
    <?php if ($error): ?>
        <p><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <form method="POST">
        <label>User ID: <input type="number" name="userID" required></label>
        <label>Film Name: <input type="text" name="filmName" required></label>
        <label>Genre: <input type="text" name="genre" required></label>
        <label>Points: <input type="number" name="points" min="1" max="10" required></label>
        <button type="submit" name="addMovie">Add Film</button>
    </form>

    <table border="1">
        <tr>
            <th>Film ID</th><th>Film Name</th><th>Genre</th>
            <th>User ID</th><th>Points</th><th>Edit</th><th>Delete</th>
        </tr>
        <?php foreach ($films as $film): ?>
        <tr>
            <td><?= htmlspecialchars($film['filmID']) ?></td>
            <td><?= htmlspecialchars($film['filmName']) ?></td>
            <td><?= htmlspecialchars($film['genre']) ?></td>
            <td><?= htmlspecialchars($film['userID'] ?? '-') ?></td>
            <td><?= htmlspecialchars($film['points'] ?? 'Not rated') ?></td>
            <td><a href="edit.php?id=<?= urlencode($film['filmID']) ?>">Edit</a></td>
            <td>
                <form method="POST" action="delete.php"
                      onsubmit="return confirm('Delete this film and all its points?');">
                    <input type="hidden" name="filmID" value="<?= htmlspecialchars($film['filmID']) ?>">
                    <button type="submit">Delete</button>
                </form>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>