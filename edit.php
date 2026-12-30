<?php
require 'connect.php';
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$id = $_GET['filmID'] ?? null;

$stmt = $pdo->prepare("SELECT * FROM films WHERE filmID = :id");
$stmt->execute([':id' => $id]);
$film = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$film) {
    exit('Film not found.');
}

if (isset($_POST['updateFilm'])) {
    $stmt = $pdo->prepare(
        "UPDATE films
         SET filmName = :filmName,
             genre = :genre
         WHERE filmID = :id"
    );

    $stmt->execute([
        ':filmName' => trim($_POST['filmName']),
        ':genre' => trim($_POST['genre']),
        ':id' => $id
    ]);

    header("Location: index.php");
    exit();
}
?>

<h2>Edit Film</h2>

<form method="POST">
    <label for="filmName">Film Name:</label>
    <input type="text" id="filmName" name="filmName"
           value="<?= htmlspecialchars($film['filmName']) ?>" required>

    <label for="genre">Genre:</label>
    <input type="text" id="genre" name="genre"
           value="<?= htmlspecialchars($film['genre']) ?>" required>

    <button type="submit" name="updateFilm">Update Film</button>
</form>