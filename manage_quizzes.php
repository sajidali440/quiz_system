<?php 
require '../includes/db.php';
include '../includes/admin_header.php'; 

// Handle Deletion
if(isset($_GET['delete'])){
    $stmt = $pdo->prepare("DELETE FROM quizzes WHERE id = ?");
    $stmt->execute([$_GET['delete']]);
    header("Location: manage_quizzes.php");
}
?>

<div class="flex justify-between items-center mb-8">
    <h2 class="text-3xl font-bold text-gray-800">Manage Quizzes</h2>
    <button onclick="document.getElementById('addModal').classList.toggle('hidden')" class="bg-indigo-600 text-white px-4 py-2 rounded-lg font-medium">+ Add Quiz</button>
</div>

<div class="bg-white rounded-xl shadow-sm overflow-hidden border border-gray-100">
    <table class="w-full text-left">
        <thead class="bg-gray-50 border-b border-gray-100">
            <tr>
                <th class="px-6 py-4 font-semibold text-gray-600">Quiz Title</th>
                <th class="px-6 py-4 font-semibold text-gray-600">Duration</th>
                <th class="px-6 py-4 font-semibold text-gray-600">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            <?php
            $quizzes = $pdo->query("SELECT * FROM quizzes")->fetchAll();
            foreach($quizzes as $q): ?>
            <tr class="hover:bg-gray-50 transition">
                <td class="px-6 py-4 font-medium text-gray-800"><?= $q['title'] ?></td>
                <td class="px-6 py-4 text-gray-500"><?= $q['timer'] ?> Mins</td>
                <td class="px-6 py-4 space-x-3">
                    <a href="add_question.php?quiz_id=<?= $q['id'] ?>" class="text-emerald-600 hover:underline">Add Questions</a>
                    <a href="?delete=<?= $q['id'] ?>" class="text-red-500 hover:underline" onclick="return confirm('Delete this quiz?')">Delete</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<div id="addModal" class="hidden mt-8 bg-gray-50 p-6 rounded-xl border-2 border-dashed border-gray-200">
    <form action="process_quiz.php" method="POST" class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <input type="text" name="title" placeholder="Quiz Title" class="p-3 rounded-lg border outline-none focus:ring-2 focus:ring-indigo-500" required>
        <input type="number" name="timer" placeholder="Time (Minutes)" class="p-3 rounded-lg border outline-none focus:ring-2 focus:ring-indigo-500" required>
        <button type="submit" class="bg-indigo-600 text-white rounded-lg font-bold">Save Quiz</button>
    </form>
</div>