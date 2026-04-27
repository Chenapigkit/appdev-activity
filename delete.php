<?php
require 'db.php'; // your connection file

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    try {
        $stmt = $pdo->prepare("DELETE FROM students WHERE id = ?");
        $stmt->execute([$id]);

        header("Location: index.php?msg=deleted");
        exit;

    } catch (PDOException $e) {
        die("Error deleting record: " . $e->getMessage());
    }
} else {
    echo "No ID provided.";
}
?>