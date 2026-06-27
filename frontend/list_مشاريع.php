**list_مشاريع.php**

<?php
// Session validation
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
    <title>مشاريع</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f7f7f7;
        }
        .header {
            background-color: #1a1d23;
            padding: 1rem;
            text-align: center;
        }
        .header a {
            color: #fff;
            text-decoration: none;
        }
        .header a:hover {
            color: #ccc;
        }
        .table {
            width: 100%;
            border-collapse: collapse;
        }
        .table th, .table td {
            border: 1px solid #ddd;
            padding: 1rem;
            text-align: center;
        }
        .table th {
            background-color: #1a1d23;
            color: #fff;
        }
        .search-bar {
            width: 50%;
            padding: 1rem;
            border: 1px solid #ddd;
            border-radius: 0.5rem;
        }
        .search-bar input[type="search"] {
            width: 100%;
            padding: 1rem;
            border: none;
            border-radius: 0.5rem;
        }
    </style>
</head>
<body>
    <div class="header">
        <a href="index.php">الرئيسية</a>
        <span class="text-teal-500 font-bold">مرحباً <?= $_SESSION['username'] ?></span>
        <a href="logout.php" class="text-emerald-600 hover:text-emerald-400">تسجيل خروج</a>
    </div>
    <div class="container mx-auto p-4">
        <h1 class="text-3xl font-bold mb-4">مشاريع</h1>
        <button class="bg-emerald-600 hover:bg-emerald-400 text-white font-bold py-2 px-4 rounded" onclick="location.href='create_مشاريع.php'">إضافة مشروع جديد</button>
        <div class="flex justify-center mb-4">
            <input type="search" class="search-bar" id="search-input" placeholder="بحث...">
        </div>
        <table class="table">
            <thead>
                <tr>
                    <th>اسم المشروع</th>
                    <th>تاريخ الإنشاء</th>
                    <th>حالة المشروع</th>
                    <th>إجراءات</th>
                </tr>
            </thead>
            <tbody id="table-body">
                <!-- Table records will be populated here -->
            </tbody>
        </table>
    </div>

    <script>
        const searchInput = document.getElementById('search-input');
        const tableBody = document.getElementById('table-body');

        searchInput.addEventListener('input', async () => {
            const searchQuery = searchInput.value.trim();
            const response = await fetch('../backend/مشاريع.php', {
                method: 'GET',
                params: { search: searchQuery }
            });
            const data = await response.json();
            const tableHtml = data.map(item => `
                <tr>
                    <td>${item.اسم_المشروع}</td>
                    <td>${item.تاريخ_الإنشاء}</td>
                    <td>${item.حالة_المشروع}</td>
                    <td>
                        <a href="edit_مشاريع.php?id=${item.id}" class="text-emerald-600 hover:text-emerald-400">تعديل</a>
                        <button class="text-red-600 hover:text-red-400" onclick="deleteProject(${item.id})">حذف</button>
                    </td>
                </tr>
            `).join('');
            tableBody.innerHTML = tableHtml;
        });

        async function deleteProject(id) {
            if (confirm('هل أنت متأكد من حذف المشروع؟')) {
                const response = await fetch('../backend/مشاريع.php', {
                    method: 'DELETE',
                    params: { id }
                });
                if (response.ok) {
                    alert('تم حذف المشروع بنجاح');
                    location.reload();
                } else {
                    alert('حدث خطأ أثناء حذف المشروع');
                }
            }
        }
    </script>
</body>
</html>


**backend/مشاريع.php**

<?php
// Database connection
$conn = new PDO('mysql:host=localhost;dbname=database_name', 'username', 'password');

// Search query
$searchQuery = $_GET['search'] ?? '';

// Fetch records
$stmt = $conn->prepare('SELECT * FROM مشاريع');
if ($searchQuery) {
    $stmt->bindParam(':search', $searchQuery);
    $stmt->execute();
    $records = $stmt->fetchAll(PDO::FETCH_ASSOC);
} else {
    $records = $conn->query('SELECT * FROM مشاريع')->fetchAll(PDO::FETCH_ASSOC);
}

// Output records
header('Content-Type: application/json');
echo json_encode($records);

Note: Replace `database_name`, `username`, and `password` with your actual database credentials. Also, make sure to adjust the SQL queries to match your database schema.