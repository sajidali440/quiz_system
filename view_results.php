<?php 
require '../includes/db.php';
session_start();

// Security Check
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

include '../includes/header.php'; 
?>

<div class="flex min-h-screen">
    <aside class="w-64 bg-slate-900 text-white hidden md:block">
        <div class="p-6">
            <h1 class="text-2xl font-bold text-indigo-400">QuizMaster</h1>
        </div>
        <nav class="mt-6">
            <a href="dashboard.php" class="block py-3 px-6 hover:bg-slate-800 transition">Dashboard</a>
            <a href="manage_quizzes.php" class="block py-3 px-6 hover:bg-slate-800 transition">Manage Quizzes</a>
            <a href="view_results.php" class="block py-3 px-6 bg-indigo-600 text-white">Student Results</a>
            <a href="../logout.php" class="block py-3 px-6 mt-10 text-red-400 hover:bg-red-900/20">Logout</a>
        </nav>
    </aside>

    <main class="flex-1 bg-slate-50 p-8">
        <div class="mb-8">
            <h2 class="text-3xl font-bold text-slate-800">Student Performance</h2>
            <p class="text-slate-500 text-sm">Review all quiz attempts across the platform.</p>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
            <table class="w-full text-left border-collapse">
                <thead class="bg-slate-50 border-b border-slate-100">
                    <tr>
                        <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase">Student</th>
                        <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase">Quiz</th>
                        <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase">Score</th>
                        <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase">Date</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    <?php
                    $query = "SELECT r.*, u.username, q.title, 
                              (SELECT COUNT(*) FROM questions WHERE quiz_id = q.id) as max_score
                              FROM results r
                              JOIN users u ON r.user_id = u.id
                              JOIN quizzes q ON r.quiz_id = q.id
                              ORDER BY r.date_taken DESC";
                    $stmt = $pdo->query($query);
                    while($row = $stmt->fetch()):
                        $percent = ($row['score'] / $row['max_score']) * 100;
                    ?>
                    <tr class="hover:bg-slate-50 transition">
                        <td class="px-6 py-4 font-semibold text-slate-700"><?= htmlspecialchars($row['username']) ?></td>
                        <td class="px-6 py-4 text-slate-600"><?= htmlspecialchars($row['title']) ?></td>
                        <td class="px-6 py-4">
                            <span class="font-bold text-indigo-600"><?= $row['score'] ?></span>
                            <span class="text-slate-400">/ <?= $row['max_score'] ?></span>
                            <div class="text-[10px] text-slate-400 mt-1"><?= round($percent) ?>% accuracy</div>
                        </td>
                        <td class="px-6 py-4 text-slate-500 text-sm">
                            <?= date('M d, Y', strtotime($row['date_taken'])) ?>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </main>
</div>