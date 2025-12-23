<?php
include 'auth_check.php';
if ($_SESSION['role'] !== 'admin') {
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
<body class="bg-gray-100">
    <div class="flex min-h-screen">
        <aside class="w-64 bg-slate-900 text-white flex-shrink-0">
            <div class="p-6">
                <h1 class="text-2xl font-bold text-indigo-400">QuizMaster <span class="text-xs text-white block">Admin Pro</span></h1>
            </div>
            <nav class="mt-6">
                <a href="dashboard.php" class="block py-3 px-6 hover:bg-slate-800 transition border-l-4 border-indigo-500 bg-slate-800">Dashboard</a>
                <a href="manage_quizzes.php" class="block py-3 px-6 hover:bg-slate-800 transition border-l-4 border-transparent">Manage Quizzes</a>
                <a href="view_results.php" class="block py-3 px-6 hover:bg-slate-800 transition border-l-4 border-transparent">Student Results</a>
                <a href="../logout.php" class="block py-3 px-6 mt-10 text-red-400 hover:bg-red-900/20 transition">Logout</a>
            </nav>
        </aside>

        <main class="flex-1 p-8">