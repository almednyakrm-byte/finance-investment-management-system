**list_مالية.php**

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
    <title>مالية</title>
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
            color: #6b6ecf;
        }
    </style>
</head>
<body class="bg-slate-900 text-white">
    <div class="container mx-auto p-4">
        <header class="bg-indigo-500 p-4 mb-4">
            <nav class="flex justify-between">
                <a href="index.php" class="text-indigo-500 hover:text-white">الرئيسية</a>
                <div class="flex items-center">
                    <span class="mr-2">مرحباً <?= $_SESSION['username'] ?></span>
                    <a href="logout.php" class="text-indigo-500 hover:text-white">تسجيل الخروج</a>
                </div>
            </nav>
        </header>
        <div class="bg-white p-4 rounded shadow-md">
            <h2 class="text-2xl font-bold mb-4">قائمة المالية</h2>
            <button class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded mb-4" onclick="location.href='create_مالية.php'">إضافة عنصر جديد</button>
            <div class="flex justify-between mb-4">
                <input type="search" id="search" class="w-full p-2 pl-10 text-sm text-gray-700 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500" placeholder="بحث...">
                <button class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded" onclick="searchRecords()">بحث</button>
            </div>
            <table class="w-full">
                <thead>
                    <tr>
                        <th class="px-4 py-2">العنصر</th>
                        <th class="px-4 py-2">الإجراءات</th>
                    </tr>
                </thead>
                <tbody id="records">
                    <?php
                    // Fetch records from backend
                    $records = json_decode(file_get_contents('../backend/مالية.php'), true);
                    foreach ($records as $record) {
                        ?>
                        <tr>
                            <td class="px-4 py-2"><?= $record['name'] ?></td>
                            <td class="px-4 py-2">
                                <a href="edit_مالية.php?id=<?= $record['id'] ?>" class="text-indigo-500 hover:text-white mr-2">تعديل</a>
                                <button class="text-red-500 hover:text-white" onclick="deleteRecord(<?= $record['id'] ?>)">حذف</button>
                            </td>
                        </tr>
                        <?php
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

    <script>
        function searchRecords() {
            const search = document.getElementById('search').value;
            fetch('../backend/مالية.php?search=' + search)
                .then(response => response.json())
                .then(data => {
                    const records = document.getElementById('records');
                    records.innerHTML = '';
                    data.forEach(record => {
                        const row = document.createElement('tr');
                        row.innerHTML = `
                            <td class="px-4 py-2">${record.name}</td>
                            <td class="px-4 py-2">
                                <a href="edit_مالية.php?id=${record.id}" class="text-indigo-500 hover:text-white mr-2">تعديل</a>
                                <button class="text-red-500 hover:text-white" onclick="deleteRecord(${record.id})">حذف</button>
                            </td>
                        `;
                        records.appendChild(row);
                    });
                });
        }

        function deleteRecord(id) {
            if (confirm('هل أنت متأكد من حذف العنصر؟')) {
                fetch('../backend/مالية.php', {
                    method: 'DELETE',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({ id: id })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('تم حذف العنصر بنجاح');
                        location.reload();
                    } else {
                        alert('حدث خطأ أثناء حذف العنصر');
                    }
                })
                .catch(error => console.error(error));
            }
        }
    </script>
</body>
</html>

**backend/مالية.php**

<?php
// Fetch records from database
$records = array(
    array('id' => 1, 'name' => 'عنصر 1'),
    array('id' => 2, 'name' => 'عنصر 2'),
    array('id' => 3, 'name' => 'عنصر 3')
);
header('Content-Type: application/json');
echo json_encode($records);

Note: This code assumes that you have a backend script (`backend/مالية.php`) that fetches records from a database and returns them as JSON. You should replace this script with your actual backend logic.