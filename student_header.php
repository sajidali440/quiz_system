<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if ($_SESSION['role'] !== 'student') {
    header("Location: ../login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <style>body { font-family: 'Inter', sans-serif; }</style>
</head>
<body class="bg-slate-50">
    <nav class="bg-white border-b border-gray-200 py-4 px-8 flex justify-between items-center sticky top-0 z-50">
        <h1 class="text-2xl font-bold text-indigo-600">QuizMaster</h1>
        <div class="flex items-center gap-6">
            <a href="dashboard.php" class="text-gray-600 hover:text-indigo-600 font-medium">Available Quizzes</a>
            <a href="my_results.php" class="text-gray-600 hover:text-indigo-600 font-medium">My Progress</a>
            <div class="h-8 w-px bg-gray-200"></div>
            <span class="text-gray-800 font-semibold">Hi, <?= htmlspecialchars($_SESSION['username']) ?></span>
            <a href="../logout.php" class="bg-red-50 text-red-600 px-4 py-2 rounded-lg text-sm font-bold hover:bg-red-100 transition">Logout</a>
        </div>
    </nav>
    <main class="max-w-7xl mx-auto p-8">