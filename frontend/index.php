<?php
session_start();

// Check if user is authenticated
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>منصة إدارة مشاريع الإبداع</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f7f7f7;
        }
        .glassmorphism-card {
            background-color: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(20px);
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
        }
    </style>
</head>
<body>
    <div class="container mx-auto p-4 pt-6 md:p-6 lg:p-12">
        <div class="flex justify-between items-center mb-4">
            <h1 class="text-3xl font-bold text-emerald-600">منصة إدارة مشاريع الإبداع</h1>
            <button class="bg-teal-500 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded" onclick="location.href='logout.php'">تسجيل خروج</button>
        </div>
        <div class="glassmorphism-card p-4">
            <h2 class="text-2xl font-bold text-emerald-600">مرحباً <?php echo $_SESSION['username']; ?></h2>
            <p class="text-gray-600">إدارة مشاريعك بسهولة و效率</p>
        </div>
        <div class="glassmorphism-card p-4 mt-4">
            <h2 class="text-2xl font-bold text-emerald-600">إحصائيات المشروع</h2>
            <div class="stats-grid">
                <div class="bg-white rounded-lg shadow-md p-4">
                    <h3 class="text-lg font-bold text-emerald-600">مشاريع</h3>
                    <p class="text-gray-600" id="project-count"></p>
                </div>
                <div class="bg-white rounded-lg shadow-md p-4">
                    <h3 class="text-lg font-bold text-emerald-600">أفراد</h3>
                    <p class="text-gray-600" id="team-count"></p>
                </div>
                <div class="bg-white rounded-lg shadow-md p-4">
                    <h3 class="text-lg font-bold text-emerald-600">تقنيات</h3>
                    <p class="text-gray-600" id="tech-count"></p>
                </div>
            </div>
        </div>
        <div class="glassmorphism-card p-4 mt-4">
            <h2 class="text-2xl font-bold text-emerald-600">روابط سريعة</h2>
            <ul class="list-none p-0 m-0">
                <li class="py-2">
                    <a href="projects.php" class="text-gray-600 hover:text-emerald-600">مشاريع</a>
                </li>
                <li class="py-2">
                    <a href="team.php" class="text-gray-600 hover:text-emerald-600">فريق</a>
                </li>
                <li class="py-2">
                    <a href="technologies.php" class="text-gray-600 hover:text-emerald-600">تقنيات</a>
                </li>
            </ul>
        </div>
    </div>

    <script>
        // Fetch stats dynamically via API calls
        fetch('/api/stats')
            .then(response => response.json())
            .then(data => {
                document.getElementById('project-count').textContent = data.projectCount;
                document.getElementById('team-count').textContent = data.teamCount;
                document.getElementById('tech-count').textContent = data.techCount;
            })
            .catch(error => console.error('Error:', error));
    </script>
</body>
</html>


This code uses Tailwind CSS for styling and includes a session check to redirect to the login page if the user is not authenticated. The dashboard layout includes a welcome message, logout button, overview stats grid, and quick links to manage modules. The stats are fetched dynamically via API calls using JavaScript.

Note: You'll need to replace `/api/stats` with the actual API endpoint that returns the stats data. Also, make sure to update the `logout.php` file to handle the logout functionality.