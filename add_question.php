<?php 
require '../includes/db.php';
include '../includes/admin_header.php'; 

$quiz_id = $_GET['quiz_id'] ?? null;

// Redirect if no quiz ID is provided
if (!$quiz_id) {
    header("Location: manage_quizzes.php");
    exit;
}

// Fetch Quiz Details
$stmt = $pdo->prepare("SELECT title FROM quizzes WHERE id = ?");
$stmt->execute([$quiz_id]);
$quiz = $stmt->fetch();

// Handle Form Submission
$message = "";
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $question = $_POST['question_text'];
    $a = $_POST['option_a'];
    $b = $_POST['option_b'];
    $c = $_POST['option_c'];
    $d = $_POST['option_d'];
    $correct = $_POST['correct_option'];

    $sql = "INSERT INTO questions (quiz_id, question_text, option_a, option_b, option_c, option_d, correct_option) 
            VALUES (?, ?, ?, ?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    if ($stmt->execute([$quiz_id, $question, $a, $b, $c, $d, $correct])) {
        $message = "Question added successfully!";
    }
}
?>

<div class="max-w-4xl mx-auto">
    <div class="flex items-center gap-4 mb-6">
        <a href="manage_quizzes.php" class="text-gray-500 hover:text-indigo-600 transition">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
        </a>
        <h2 class="text-3xl font-bold text-gray-800">Add Questions to: <span class="text-indigo-600"><?= htmlspecialchars($quiz['title']) ?></span></h2>
    </div>

    <?php if($message): ?>
        <div class="bg-emerald-100 border border-emerald-400 text-emerald-700 px-4 py-3 rounded-lg mb-6">
            <?= $message ?>
        </div>
    <?php endif; ?>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8 mb-10">
        <form method="POST" class="space-y-6">
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Question Text</label>
                <textarea name="question_text" required rows="3" class="w-full p-4 border border-gray-200 rounded-xl focus:ring-2 focus:ring-indigo-500 outline-none transition" placeholder="Enter your question here..."></textarea>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-600 mb-1">Option A</label>
                    <input type="text" name="option_a" required class="w-full p-3 border border-gray-200 rounded-lg outline-none focus:border-indigo-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-600 mb-1">Option B</label>
                    <input type="text" name="option_b" required class="w-full p-3 border border-gray-200 rounded-lg outline-none focus:border-indigo-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-600 mb-1">Option C</label>
                    <input type="text" name="option_c" required class="w-full p-3 border border-gray-200 rounded-lg outline-none focus:border-indigo-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-600 mb-1">Option D</label>
                    <input type="text" name="option_d" required class="w-full p-3 border border-gray-200 rounded-lg outline-none focus:border-indigo-500">
                </div>
            </div>

            <div class="w-full md:w-1/3">
                <label class="block text-sm font-semibold text-gray-700 mb-2">Correct Answer</label>
                <select name="correct_option" class="w-full p-3 border border-gray-200 rounded-lg outline-none focus:ring-2 focus:ring-indigo-500">
                    <option value="A">Option A</option>
                    <option value="B">Option B</option>
                    <option value="C">Option C</option>
                    <option value="D">Option D</option>
                </select>
            </div>

            <button type="submit" class="bg-indigo-600 text-white px-8 py-3 rounded-xl font-bold hover:bg-indigo-700 shadow-lg shadow-indigo-200 transition">
                Save Question
            </button>
        </form>
    </div>

    <h3 class="text-xl font-bold text-gray-800 mb-4">Existing Questions</h3>
    <div class="space-y-4">
        <?php
        $questions = $pdo->prepare("SELECT * FROM questions WHERE quiz_id = ?");
        $questions->execute([$quiz_id]);
        while($q = $questions->fetch()): ?>
            <div class="bg-white p-5 rounded-xl border border-gray-100 shadow-sm flex justify-between items-start">
                <div>
                    <p class="font-medium text-gray-900"><?= htmlspecialchars($q['question_text']) ?></p>
                    <p class="text-sm text-emerald-600 mt-1 font-bold">Correct: Option <?= $q['correct_option'] ?></p>
                </div>
                <a href="delete_question.php?id=<?= $q['id'] ?>&quiz_id=<?= $quiz_id ?>" class="text-red-400 hover:text-red-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                </a>
            </div>
        <?php endwhile; ?>
    </div>
</div>