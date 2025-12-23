<?php
require '../includes/db.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_SESSION['role'] == 'admin') {
    $title = $_POST['title'];
    $timer = $_POST['timer'];

    $stmt = $pdo->prepare("INSERT INTO quizzes (title, timer) VALUES (?, ?)");
    $stmt->execute([$title, $timer]);

    header("Location: manage_quizzes.php?success=1");
}
?>