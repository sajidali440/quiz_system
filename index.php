<?php include 'includes/header.php'; ?>

<nav class="flex items-center justify-between px-10 py-6 bg-white shadow-sm">
    <div class="text-2xl font-bold text-indigo-600 tracking-tight">QuizMaster<span class="text-slate-800">.</span></div>
    <div class="space-x-4">
        <a href="login.php" class="text-gray-600 hover:text-indigo-600 font-medium">Login</a>
        <a href="register.php" class="bg-indigo-600 text-white px-6 py-2 rounded-full font-bold hover:bg-indigo-700 transition shadow-lg shadow-indigo-200">Get Started</a>
    </div>
</nav>

<div class="relative bg-white overflow-hidden">
    <div class="max-w-7xl mx-auto">
        <div class="relative z-10 pb-8 bg-white sm:pb-16 md:pb-20 lg:max-w-2xl lg:w-full lg:pb-28 xl:pb-32">
            <main class="mt-10 mx-auto max-w-7xl px-4 sm:mt-12 sm:px-6 md:mt-16 lg:mt-20 lg:px-8 xl:mt-28">
                <div class="sm:text-center lg:text-left">
                    <h2 class="text-4xl tracking-tight font-extrabold text-gray-900 sm:text-5xl md:text-6xl">
                        <span class="block xl:inline">Advanced Quiz System for</span>
                        <span class="block text-indigo-600 xl:inline">Academic Excellence</span>
                    </h2>
                    <p class="mt-3 text-base text-gray-500 sm:mt-5 sm:text-lg sm:max-w-xl sm:mx-auto md:mt-5 md:text-xl lg:mx-0">
                        A robust, secure, and intuitive platform designed for MSc Semester 2 Web Development project. Featuring real-time tracking, secure authentication, and administrative controls.
                    </p>
                    <div class="mt-5 sm:mt-8 sm:flex sm:justify-center lg:justify-start">
                        <div class="rounded-md shadow">
                            <a href="register.php" class="w-full flex items-center justify-center px-8 py-3 border border-transparent text-base font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 md:py-4 md:text-lg md:px-10">
                                Register as Student
                            </a>
                        </div>
                        <div class="mt-3 sm:mt-0 sm:ml-3">
                            <a href="login.php" class="w-full flex items-center justify-center px-8 py-3 border border-transparent text-base font-medium rounded-md text-indigo-700 bg-indigo-100 hover:bg-indigo-200 md:py-4 md:text-lg md:px-10">
                                Admin Portal
                            </a>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>
</div>

<div class="py-12 bg-slate-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
                <div class="text-indigo-600 font-bold mb-2">01. Secure</div>
                <p class="text-gray-600">PDO-based database queries and hashed passwords for maximum security.</p>
            </div>
            <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
                <div class="text-indigo-600 font-bold mb-2">02. Real-time</div>
                <p class="text-gray-600">JavaScript powered countdown timers for strict examination control.</p>
            </div>
            <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
                <div class="text-indigo-600 font-bold mb-2">03. Insights</div>
                <p class="text-gray-600">Detailed performance analytics for both students and administrators.</p>
            </div>
        </div>
    </div>
</div>
</body>
</html>