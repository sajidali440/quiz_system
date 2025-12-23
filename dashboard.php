<?php 

require '../includes/db.php';
include '../includes/student_header.php'; 

// Fetch all quizzes
$quizzes = $pdo->query("SELECT * FROM quizzes")->fetchAll();
?>

<div class="mb-10">
    <h2 class="text-3xl font-bold text-gray-900">Welcome to your Dashboard</h2>
    <p class="text-gray-500">Select a quiz below to test your knowledge.</p>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
    <?php foreach($quizzes as $quiz): 
        // Count questions for this quiz
        $q_count = $pdo->prepare("SELECT COUNT(*) FROM questions WHERE quiz_id = ?");
        $q_count->execute([$quiz['id']]);
        $total_q = $q_count->fetchColumn();
    ?>
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 hover:shadow-md transition group">
        <div class="flex justify-between items-start mb-4">
            <div class="bg-indigo-100 p-3 rounded-xl text-indigo-600 group-hover:bg-indigo-600 group-hover:text-white transition">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path></svg>
            </div>
            <span class="bg-slate-100 text-slate-600 text-xs font-bold px-3 py-1 rounded-full"><?= $quiz['timer'] ?> Mins</span>
        </div>
        
        <h3 class="text-xl font-bold text-gray-800 mb-2"><?= htmlspecialchars($quiz['title']) ?></h3>
        <p class="text-gray-500 text-sm mb-6"><?= $total_q ?> Multiple Choice Questions</p>
        
        <a href="take_quiz.php?id=<?= $quiz['id'] ?>" class="block text-center bg-indigo-600 text-white py-3 rounded-xl font-bold hover:bg-indigo-700 transition shadow-lg shadow-indigo-100">
            Start Quiz
        </a>
    </div>
    <?php endforeach; ?>
</div>

<?php if(empty($quizzes)): ?>
    <div class="text-center py-20 bg-white rounded-2xl border border-dashed">
        <p class="text-gray-400">No quizzes available at the moment. Check back later!</p>
    </div>
<?php endif; ?>