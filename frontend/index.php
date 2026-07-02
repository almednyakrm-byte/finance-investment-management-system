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
    <title>نظام إدارة التمويل والاستثمار</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f5f5f5;
        }
        .glassmorphism-card {
            background-color: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(20px);
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>
<body>
    <div class="flex justify-between items-center p-4 bg-slate-900 text-white">
        <h1 class="text-3xl font-bold">نظام إدارة التمويل والاستثمار</h1>
        <button class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded" onclick="location.href='logout.php'">تسجيل خروج</button>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 p-4">
        <div class="glassmorphism-card bg-white p-4">
            <h2 class="text-lg font-bold">إجمالي الميزانية</h2>
            <p id="budget-total"></p>
        </div>
        <div class="glassmorphism-card bg-white p-4">
            <h2 class="text-lg font-bold">إجمالي الاستثمارات</h2>
            <p id="investment-total"></p>
        </div>
        <div class="glassmorphism-card bg-white p-4">
            <h2 class="text-lg font-bold">عدد المشاريع</h2>
            <p id="project-count"></p>
        </div>
    </div>
    <div class="p-4">
        <h2 class="text-2xl font-bold">الرابط السريع</h2>
        <ul class="flex justify-between items-center gap-4 p-4">
            <li><a href="#" class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded">مالية</a></li>
            <li><a href="#" class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded">استثمارات</a></li>
            <li><a href="#" class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded">مشاريع</a></li>
        </ul>
    </div>

    <script>
        fetch('/api/stats')
            .then(response => response.json())
            .then(data => {
                document.getElementById('budget-total').innerHTML = `إجمالي الميزانية: ${data.budgetTotal}`;
                document.getElementById('investment-total').innerHTML = `إجمالي الاستثمارات: ${data.investmentTotal}`;
                document.getElementById('project-count').innerHTML = `عدد المشاريع: ${data.projectCount}`;
            })
            .catch(error => console.error(error));
    </script>
</body>
</html>


This code assumes you have a backend API that returns the stats in JSON format, and a `logout.php` file that handles the logout functionality.

Please note that you need to replace `/api/stats` with the actual URL of your backend API that returns the stats.

Also, you need to make sure that the `logout.php` file is correctly implemented to handle the logout functionality.

This code uses Tailwind CSS for styling, and it includes a basic layout with a welcome message, logout button, overview stats grid, and quick links to manage modules. The stats are fetched dynamically via a JavaScript API call from the backend files.