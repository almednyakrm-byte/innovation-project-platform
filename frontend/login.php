<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link href="https://cdn.tailwindcss.com" rel="stylesheet">
</head>
<body class="h-screen bg-gradient-to-r from-emerald-600 to-teal-500">
    <div class="flex justify-center items-center h-full">
        <div class="glassmorphism bg-white p-10 rounded-lg shadow-2xl w-96">
            <h1 class="text-3xl font-bold text-center mb-5 text-teal-500">Login</h1>
            <form id="login-form">
                <div class="mb-4">
                    <label for="username" class="block text-sm font-medium text-gray-700">Username</label>
                    <input type="text" id="username" name="username" class="block p-2 w-full text-sm text-gray-700 border-gray-300 rounded-lg focus:ring-teal-500 focus:border-teal-500" pattern="[A-Za-z\u0600-\u06FF0-9\s]+" required>
                    <div id="username-error" class="text-red-500 hidden"></div>
                </div>
                <div class="mb-4">
                    <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
                    <input type="password" id="password" name="password" class="block p-2 w-full text-sm text-gray-700 border-gray-300 rounded-lg focus:ring-teal-500 focus:border-teal-500" required>
                    <div id="password-error" class="text-red-500 hidden"></div>
                </div>
                <button type="submit" class="bg-teal-500 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded">Login</button>
                <p class="text-sm text-gray-700 mt-2">Don't have an account? <a href="register.php" class="text-teal-500 hover:text-teal-700">Register</a></p>
            </form>
        </div>
    </div>

    <script>
        const form = document.getElementById('login-form');
        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            const username = document.getElementById('username').value;
            const password = document.getElementById('password').value;
            const response = await fetch('../backend/auth.php?action=login', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({ username, password })
            });
            const data = await response.json();
            if (data.success) {
                window.location.href = 'dashboard.php';
            } else {
                document.getElementById('username-error').textContent = data.username_error ? data.username_error : '';
                document.getElementById('password-error').textContent = data.password_error ? data.password_error : '';
                document.getElementById('username-error').classList.remove('hidden');
                document.getElementById('password-error').classList.remove('hidden');
                setTimeout(() => {
                    document.getElementById('username-error').classList.add('hidden');
                    document.getElementById('password-error').classList.add('hidden');
                }, 3000);
            }
        });
    </script>
</body>
</html>


This code uses Tailwind CSS to create a premium-looking login page with a glassmorphic layout and gradients. The form includes input fields for username and password, and uses standard HTML input pattern validators to support Arabic and Latin characters. The form is submitted using AJAX with the Fetch API, and the response is handled dynamically. If the login is successful, the user is redirected to the dashboard page. If the login fails, error messages are displayed below the input fields and hidden after 3 seconds.