<!-- login.php -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link href="https://cdn.tailwindcss.com" rel="stylesheet">
    <style>
        body {
            background-image: linear-gradient(to bottom, #1a1d23, #2c2f36);
            background-size: 100% 300px;
            background-position: 0% 100%;
            transition: background-position 1s;
        }
        
        .glassmorphic {
            background: linear-gradient(90deg, #1a1d23, #2c2f36);
            background-clip: text;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        
        .gradient {
            background: linear-gradient(to bottom, #1a1d23, #2c2f36);
            background-size: 100% 300px;
            background-position: 0% 100%;
            transition: background-position 1s;
        }
        
        .gradient:hover {
            background-position: 0% 0%;
        }
    </style>
</head>
<body class="h-screen flex justify-center items-center bg-gray-200">
    <div class="glassmorphic w-96 h-96 p-8 bg-white rounded-lg shadow-lg flex flex-col items-center justify-center">
        <h1 class="text-3xl font-bold text-slate-900 mb-4">Login</h1>
        <form id="login-form" class="flex flex-col w-full">
            <div class="flex flex-col mb-4">
                <label for="username" class="text-slate-900">Username:</label>
                <input type="text" id="username" name="username" class="w-full p-2 border border-gray-400 rounded-lg focus:outline-none focus:ring focus:ring-slate-900" pattern="[A-Za-z\u0600-\u06FF0-9\s]+" required>
                <small id="username-error" class="text-red-500 hidden"></small>
            </div>
            <div class="flex flex-col mb-4">
                <label for="password" class="text-slate-900">Password:</label>
                <input type="password" id="password" name="password" class="w-full p-2 border border-gray-400 rounded-lg focus:outline-none focus:ring focus:ring-slate-900" required>
                <small id="password-error" class="text-red-500 hidden"></small>
            </div>
            <button type="submit" class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded-lg">Login</button>
            <p class="text-slate-900 mt-4">Don't have an account? <a href="register.php" class="text-indigo-500 hover:text-indigo-700">Register</a></p>
        </form>
    </div>

    <script>
        const form = document.getElementById('login-form');
        const usernameInput = document.getElementById('username');
        const passwordInput = document.getElementById('password');
        const usernameError = document.getElementById('username-error');
        const passwordError = document.getElementById('password-error');

        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            usernameError.textContent = '';
            passwordError.textContent = '';
            usernameInput.classList.remove('border-red-500');
            passwordInput.classList.remove('border-red-500');

            const formData = new FormData(form);
            try {
                const response = await fetch('../backend/auth.php?action=login', {
                    method: 'POST',
                    body: formData
                });

                if (response.ok) {
                    const data = await response.json();
                    if (data.success) {
                        window.location.href = 'dashboard.php';
                    } else {
                        usernameError.textContent = data.usernameError;
                        passwordError.textContent = data.passwordError;
                        usernameInput.classList.add('border-red-500');
                        passwordInput.classList.add('border-red-500');
                    }
                } else {
                    throw new Error('Failed to login');
                }
            } catch (error) {
                console.error(error);
                alert('Failed to login');
            }
        });
    </script>
</body>
</html>


This code creates a premium-looking login page using Tailwind CSS. It includes a glassmorphic layout, gradients, and a form for username and password input. The form is validated using standard HTML input pattern validators to support Arabic and Latin characters. The form is submitted using AJAX with the Fetch API to the `../backend/auth.php?action=login` endpoint. The response or error is handled dynamically using JavaScript. The page also includes a direct link to the `register.php` page.