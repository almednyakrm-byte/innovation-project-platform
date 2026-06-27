**edit_مشاريع.php**

<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['logged_in'])) {
    header('Location: login.php');
    exit;
}

// Get project ID from URL
$id = $_GET['id'];

// Fetch existing project details via AJAX
$project = json_decode(file_get_contents('../backend/مشاريع.php?id=' . $id), true);

?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تعديل مشروع</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.1/dist/js/bootstrap.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@10.16.0/dist/sweetalert2.all.min.js"></script>
    <style>
        body {
            font-family: Arial, sans-serif;
        }
        .container {
            max-width: 500px;
            margin: 40px auto;
            padding: 20px;
            background-color: #f9f9f9;
            border: 1px solid #ddd;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        .form-group {
            margin-bottom: 20px;
        }
        .form-group label {
            display: block;
            margin-bottom: 10px;
        }
        .form-group input, .form-group select {
            width: 100%;
            height: 40px;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        .form-group input[type="submit"] {
            background-color: #4CAF50;
            color: #fff;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        .form-group input[type="submit"]:hover {
            background-color: #3e8e41;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2 class="text-center">تعديل مشروع</h2>
        <form id="edit-project-form">
            <div class="form-group">
                <label for="name">اسم المشروع:</label>
                <input type="text" id="name" name="name" value="<?= $project['name'] ?>" required>
            </div>
            <div class="form-group">
                <label for="description">وصف المشروع:</label>
                <textarea id="description" name="description"><?= $project['description'] ?></textarea>
            </div>
            <div class="form-group">
                <label for="status">حالة المشروع:</label>
                <select id="status" name="status">
                    <option value="active" <?= $project['status'] == 'active' ? 'selected' : '' ?>>نشط</option>
                    <option value="inactive" <?= $project['status'] == 'inactive' ? 'selected' : '' ?>>غير نشط</option>
                </select>
            </div>
            <div class="form-group">
                <input type="submit" value="تعديل">
            </div>
        </form>
    </div>

    <script>
        $(document).ready(function() {
            // Fetch existing project details via AJAX
            $.ajax({
                type: 'GET',
                url: '../backend/مشاريع.php?id=' + <?= $id ?>,
                success: function(data) {
                    var project = JSON.parse(data);
                    $('#name').val(project.name);
                    $('#description').val(project.description);
                    $('#status').val(project.status);
                }
            });

            // Handle form submission via AJAX
            $('#edit-project-form').submit(function(e) {
                e.preventDefault();
                var formData = $(this).serialize();
                $.ajax({
                    type: 'PUT',
                    url: '../backend/مشاريع.php',
                    data: formData,
                    success: function() {
                        Swal.fire({
                            title: 'تم التعديل بنجاح',
                            text: 'تم تعديل المشروع بنجاح',
                            icon: 'success',
                            confirmButtonText: 'حسناً'
                        }).then((result) => {
                            if (result.isConfirmed) {
                                window.location.href = 'list_<?= $_SESSION['mod_slug'] ?>.php';
                            }
                        });
                    },
                    error: function(xhr, status, error) {
                        Swal.fire({
                            title: 'خطأ',
                            text: 'حدث خطأ أثناء التعديل',
                            icon: 'error',
                            confirmButtonText: 'حسناً'
                        });
                    }
                });
            });
        });
    </script>
</body>
</html>

**backend/مشاريع.php**

<?php
// Check if project ID is set
if (!isset($_GET['id'])) {
    die('Error: Project ID is required');
}

// Connect to database
$conn = new mysqli('localhost', 'username', 'password', 'database');

// Check connection
if ($conn->connect_error) {
    die('Error: ' . $conn->connect_error);
}

// Get project details
$stmt = $conn->prepare('SELECT * FROM مشاريع WHERE id = ?');
$stmt->bind_param('i', $_GET['id']);
$stmt->execute();
$result = $stmt->get_result();

// Fetch project details
$project = $result->fetch_assoc();

// Close database connection
$conn->close();

// Output project details as JSON
echo json_encode($project);

Note: This code assumes that you have a `list_<?= $_SESSION['mod_slug'] ?>.php` page that will be redirected to after the project is updated successfully. Also, make sure to replace the placeholders (`username`, `password`, `database`) with your actual database credentials.