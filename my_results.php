<?php 
require '../includes/db.php';
include '../includes/student_header.php'; 

$user_id = $_SESSION['user_id'];

// 1. Fetch History with Quiz Titles
$query = "SELECT r.*, q.title, 
          (SELECT COUNT(*) FROM questions WHERE quiz_id = q.id) as total_questions 
          FROM results r 
          JOIN quizzes q ON r.quiz_id = q.id 
          WHERE r.user_id = ? 
          ORDER BY r.date_taken DESC";
$stmt = $pdo->prepare($query);
$stmt->execute([$user_id]);
$results = $stmt->fetchAll();

// 2. Calculate Quick Stats
$total_attempts = count($results);
$avg_score = $total_attempts > 0 ? array_sum(array_column($results, 'score')) / $total_attempts : 0;
?>

<div class="mb-10">
    <h2 class="text-3xl font-bold text-gray-900">My Performance</h2>
    <p class="text-gray-500">Track your progress and review your scores.</p>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-12">
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
        <p class="text-sm font-semibold text-gray-400 uppercase tracking-wider">Quizzes Taken</p>
        <h3 class="text-3xl font-bold text-indigo-600"><?= $total_attempts ?></h3>
    </div>
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
        <p class="text-sm font-semibold text-gray-400 uppercase tracking-wider">Average Correct</p>
        <h3 class="text-3xl font-bold text-emerald-500"><?= number_format($avg_score, 1) ?></h3>
    </div>
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
        <p class="text-sm font-semibold text-gray-400 uppercase tracking-wider">Status</p>
        <h3 class="text-3xl font-bold text-amber-500">Active Learner</h3>
    </div>
</div>

<div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
    <table class="w-full text-left border-collapse">
        <thead class="bg-gray-50 border-b border-gray-100">
            <tr>
                <th class="px-8 py-5 text-sm font-bold text-gray-600 uppercase">Quiz Name</th>
                <th class="px-8 py-5 text-sm font-bold text-gray-600 uppercase">Date</th>
                <th class="px-8 py-5 text-sm font-bold text-gray-600 uppercase text-center">Score</th>
                <th class="px-8 py-5 text-sm font-bold text-gray-600 uppercase text-right">Performance</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            <?php foreach($results as $res): 
                $percentage = ($res['total_questions'] > 0) ? ($res['score'] / $res['total_questions']) * 100 : 0;
                
                // Set color based on performance
                $color = "text-red-500";
                $bg = "bg-red-50";
                if($percentage >= 80) { $color = "text-emerald-600"; $bg = "bg-emerald-50"; }
                elseif($percentage >= 50) { $color = "text-amber-600"; $bg = "bg-amber-50"; }
            ?>
            <tr class="hover:bg-slate-50 transition">
                <td class="px-8 py-5">
                    <span class="font-bold text-gray-800 text-lg"><?= htmlspecialchars($res['title']) ?></span>
                </td>
                <td class="px-8 py-5 text-gray-500 text-sm">
                    <?= date('M d, Y', strtotime($res['date_taken'])) ?>
                </td>
                <td class="px-8 py-5 text-center">
                    <span class="font-mono font-bold text-xl"><?= $res['score'] ?></span>
                    <span class="text-gray-400">/ <?= $res['total_questions'] ?></span>
                </td>
                <td class="px-8 py-5 text-right">
                    <span class="<?= $bg ?> <?= $color ?> px-4 py-1.5 rounded-full text-xs font-black uppercase tracking-widest border border-current opacity-80">
                        <?= round($percentage) ?>%
                    </span>
                </td>
            </tr>
            <?php endforeach; ?>

            <?php if(empty($results)): ?>
            <tr>
                <td colspan="4" class="px-8 py-20 text-center text-gray-400 italic">
                    You haven't attempted any quizzes yet. <a href="dashboard.php" class="text-indigo-600 font-bold hover:underline">Start now!</a>
                </td>
            </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

</main>
</body>
</html>