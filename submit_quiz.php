<?php
require '../includes/db.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $quiz_id = $_POST['quiz_id'];
    $user_id = $_SESSION['user_id'];
    $answers = $_POST['answer'] ?? []; // Array of [question_id => selected_option]
    $score = 0;

    // Fetch correct answers for this quiz
    $stmt = $pdo->prepare("SELECT id, correct_option FROM questions WHERE quiz_id = ?");
    $stmt->execute([$quiz_id]);
    $correct_answers = $stmt->fetchAll(PDO::FETCH_KEY_PAIR); // returns [id => 'A']

    foreach ($answers as $q_id => $selected) {
        if (isset($correct_answers[$q_id]) && $correct_answers[$q_id] == $selected) {
            $score++;
        }
    }

    // Save Result
    $stmt = $pdo->prepare("INSERT INTO results (user_id, quiz_id, score) VALUES (?, ?, ?)");
    $stmt->execute([$user_id, $quiz_id, $score]);

    header("Location: my_results.php?score=$score&total=" . count($correct_answers));
}