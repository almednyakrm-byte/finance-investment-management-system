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
            font-family: 'Arial', sans-serif;
            background-color: #f7f7f7;
        }
        .bg-slate-900 {
            background-color: #1a1d23;
        }
        .text-indigo-500 {
            color: #6b7280;
        }
        .text-slate-900 {
            color: #1a1d23;
        }
    </style>
</head>
<body class="bg-slate-900 text-indigo-500">
    <div class="container mx-auto p-4">
        <header class="bg-slate-900 p-4 mb-4">
            <nav class="flex justify-between">
                <a href="index.php" class="text-indigo-500 hover:text-white">الرئيسية</a>
                <div class="flex items-center">
                    <span class="text-slate-900 mr-2">مرحباً, <?php echo $_SESSION['username']; ?></span>
                    <a href="logout.php" class="text-indigo-500 hover:text-white">تسجيل خروج</a>
                </div>
            </nav>
        </header>
        <main class="bg-slate-900 p-4">
            <h1 class="text-3xl text-indigo-500 mb-4">مشاريع</h1>
            <button class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded mb-4" onclick="location.href='create_مشاريع.php'">إضافة مشروع جديد</button>
            <div class="flex justify-between mb-4">
                <input type="search" id="search" class="bg-slate-900 text-indigo-500 p-2 rounded w-full mr-2" placeholder="بحث...">
                <button class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded" onclick="search()">بحث</button>
            </div>
            <table class="w-full border-collapse border border-slate-900">
                <thead>
                    <tr>
                        <th class="border border-slate-900 p-2">اسم المشروع</th>
                        <th class="border border-slate-900 p-2">تاريخ الإنشاء</th>
                        <th class="border border-slate-900 p-2">الإجراءات</th>
                    </tr>
                </thead>
                <tbody id="records">
                    <!-- Records will be loaded here -->
                </tbody>
            </table>
        </main>
    </div>

    <script>
        const searchInput = document.getElementById('search');
        const recordsContainer = document.getElementById('records');

        function search() {
            const searchQuery = searchInput.value.trim();
            if (searchQuery) {
                fetch('../backend/مشاريع.php', {
                    method: 'GET',
                    params: { search: searchQuery }
                })
                .then(response => response.json())
                .then(data => {
                    recordsContainer.innerHTML = '';
                    data.forEach(record => {
                        const row = document.createElement('tr');
                        row.innerHTML = `
                            <td class="border border-slate-900 p-2">${record.name}</td>
                            <td class="border border-slate-900 p-2">${record.created_at}</td>
                            <td class="border border-slate-900 p-2">
                                <a href="edit_مشاريع.php?id=${record.id}" class="text-indigo-500 hover:text-white">تعديل</a>
                                <button class="text-red-500 hover:text-red-700" onclick="deleteRecord(${record.id})">حذف</button>
                            </td>
                        `;
                        recordsContainer.appendChild(row);
                    });
                });
            } else {
                fetch('../backend/مشاريع.php')
                .then(response => response.json())
                .then(data => {
                    recordsContainer.innerHTML = '';
                    data.forEach(record => {
                        const row = document.createElement('tr');
                        row.innerHTML = `
                            <td class="border border-slate-900 p-2">${record.name}</td>
                            <td class="border border-slate-900 p-2">${record.created_at}</td>
                            <td class="border border-slate-900 p-2">
                                <a href="edit_مشاريع.php?id=${record.id}" class="text-indigo-500 hover:text-white">تعديل</a>
                                <button class="text-red-500 hover:text-red-700" onclick="deleteRecord(${record.id})">حذف</button>
                            </td>
                        `;
                        recordsContainer.appendChild(row);
                    });
                });
            }
        }

        function deleteRecord(id) {
            if (confirm('هل أنت متأكد من حذف هذا المشروع؟')) {
                fetch('../backend/مشاريع.php', {
                    method: 'DELETE',
                    params: { id }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('تم حذف المشروع بنجاح');
                        search();
                    } else {
                        alert('حدث خطأ أثناء حذف المشروع');
                    }
                });
            }
        }

        search();
    </script>
</body>
</html>

This code uses the Fetch API to load the list of records from the backend and to delete records. It also includes a search bar that filters the records in real-time. The UI is built using Tailwind CSS.