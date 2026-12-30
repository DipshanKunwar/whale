<?php
require 'connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['filmID'])) {

    $filmID = $_POST['filmID'];

    try {
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $pdo->beginTransaction();

        // Delete related points first
        $stmt = $pdo->prepare("DELETE FROM points WHERE filmID = :filmID");
        $stmt->execute([':filmID' => $filmID]);

        // Delete the film
        $stmt = $pdo->prepare("DELETE FROM movies WHERE movieID = :filmID");
        $stmt->execute([':filmID' => $filmID]);

        $pdo->commit();

    } catch (PDOException $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        error_log($e->getMessage());
        exit('Could not delete the film.');
    }
}

header("Location: index.php");
exit();