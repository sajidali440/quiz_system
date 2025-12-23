<?php
session_start();
require '../includes/db.php';

$quiz_id = $_GET['id'] ?? null;
if (!$quiz_id) { header("Location: dashboard.php"); exit; }

// Fetch Quiz & Questions
$stmt = $pdo->prepare("SELECT * FROM quizzes WHERE id = ?");
$stmt->execute([$quiz_id]);
$quiz = $stmt->fetch();

$stmt = $pdo->prepare("SELECT * FROM questions WHERE quiz_id = ? ORDER BY RAND()");
$stmt->execute([$quiz_id]);
$questions = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        /* Custom radio styling for 'Card' look */
        input[type="radio"]:checked + label {
            border-color: #4f46e5;
            background-color: #f5f3ff;
            color: #4f46e5;
        }
    </style>
</head>
<body class="bg-slate-50 min-h-screen pb-20">

    <header class="bg-white border-b sticky top-0 z-50">
        <div class="max-w-4xl mx-auto px-6 py-4 flex justify-between items-center">
            <div>
                <h1 class="text-xl font-bold text-gray-800"><?= htmlspecialchars($quiz['title']) ?></h1>
                <p class="text-sm text-gray-500"><?= count($questions) ?> Questions</p>
            </div>
            <div id="timer-box" class="bg-red-50 text-red-600 px-4 py-2 rounded-full font-mono font-bold text-lg border border-red-100">
                00:00
            </div>
        </div>
        <div class="w-full bg-gray-100 h-1">
            <div id="progress-bar" class="bg-indigo-600 h-1 transition-all duration-500" style="width: 0%"></div>
        </div>
    </header>

    <div class="max-w-3xl mx-auto px-6 mt-10">
        <form id="quizForm" action="submit_quiz.php" method="POST" class="space-y-12">
            <input type="hidden" name="quiz_id" value="<?= $quiz_id ?>">
            
            <?php foreach($questions as $index => $q): ?>
                <div class="question-card bg-white p-8 rounded-2xl shadow-sm border border-gray-100">
                    <div class="flex items-center gap-3 mb-6">
                        <span class="bg-indigo-600 text-white w-8 h-8 rounded-full flex items-center justify-center text-sm font-bold">
                            <?= $index + 1 ?>
                        </span>
                        <h3 class="text-lg font-semibold text-gray-800"><?= htmlspecialchars($q['question_text']) ?></h3>
                    </div>

                    <div class="grid grid-cols-1 gap-3">
                        <?php foreach(['A', 'B', 'C', 'D'] as $opt): ?>
                            <?php $opt_key = 'option_' . strtolower($opt); ?>
                            <div class="relative">
                                <input type="radio" name="answer[<?= $q['id'] ?>]" value="<?= $opt ?>" 
                                       id="q<?= $q['id'].$opt ?>" class="hidden peer" required>
                                <label for="q<?= $q['id'].$opt ?>" class="flex items-center p-4 border-2 border-gray-100 rounded-xl cursor-pointer hover:bg-gray-50 transition peer-checked:border-indigo-600 peer-checked:bg-indigo-50">
                                    <span class="w-6 h-6 border-2 border-gray-300 rounded-full mr-4 flex items-center justify-center text-xs font-bold peer-checked:border-indigo-600">
                                        <?= $opt ?>
                                    </span>
                                    <?= htmlspecialchars($q[$opt_key]) ?>
                                </label>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endforeach; ?>

            <button type="submit" class="w-full bg-indigo-600 text-white py-4 rounded-xl font-bold text-lg shadow-lg hover:bg-indigo-700 transition">
                Submit Final Answers
            </button>
        </form>
    </div>

    <script>
        let timeInSeconds = <?= $quiz['timer'] * 60 ?>;
        const timerDisplay = document.getElementById('timer-box');
        const form = document.getElementById('quizForm');

        const countdown = setInterval(() => {
            let minutes = Math.floor(timeInSeconds / 60);
            let seconds = timeInSeconds % 60;

            timerDisplay.innerText = `${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`;

            if (timeInSeconds <= 0) {
                clearInterval(countdown);
                alert("Time is up! Your quiz will be submitted automatically.");
                form.submit();
            }
            timeInSeconds--;
        }, 1000);

        // Progress Bar Logic
        const inputs = document.querySelectorAll('input[type="radio"]');
        const totalQuestions = <?= count($questions) ?>;
        inputs.forEach(input => {
            input.addEventListener('change', () => {
                const answered = document.querySelectorAll('input[type="radio"]:checked').length;
                document.getElementById('progress-bar').style.width = (answered / totalQuestions * 100) + "%";
            });
        });
    </script>
</body>
</html>