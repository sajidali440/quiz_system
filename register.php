<?php 
session_start();
require 'includes/db.php';
$message = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    // CHANGE THIS: Remove the password_hash() function
$password = $_POST['password'];
    $role = $_POST['role'];

    try {
        $stmt = $pdo->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, ?)");
        $stmt->execute([$username, $password, $role]);
        header("Location: login.php?success=Account Created");
    } catch (PDOException $e) {
        $message = "Username already exists!";
    }
}
?>

<?php include 'includes/header.php'; ?>
<div class="flex min-h-screen">
    <div class="hidden lg:flex flex-col justify-center w-1/2 bg-indigo-600 p-12 text-white">
        <h1 class="text-5xl font-bold mb-6">Master Your Knowledge.</h1>
        <p class="text-lg text-indigo-100">Join our advanced quiz platform designed for academic excellence.</p>
    </div>

    <div class="w-full lg:w-1/2 flex items-center justify-center p-8">
        <div class="max-w-md w-full">
            <h2 class="text-3xl font-bold text-gray-900 mb-2">Create Account</h2>
            <p class="text-gray-500 mb-8">Start your journey with QuizMaster today.</p>

            <?php if($message): ?>
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4"><?= $message ?></div>
            <?php endif; ?>

            <form method="POST" class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Username</label>
                    <input type="text" name="username" required class="w-full mt-1 p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Password</label>
                    <input type="password" name="password" required class="w-full mt-1 p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">I am a...</label>
                    <select name="role" class="w-full mt-1 p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none">
                        <option value="student">Student</option>
                        <option value="admin">Administrator</option>
                    </select>
                </div>
                <button type="submit" class="w-full bg-indigo-600 text-white p-3 rounded-lg font-semibold hover:bg-indigo-700 transition">Sign Up</button>
            </form>
            <p class="mt-6 text-center text-gray-600">Already have an account? <a href="login.php" class="text-indigo-600 font-bold">Login</a></p>
        </div>
    </div>
</div>
</body>
</html>