**create_استثمارات.php**

<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}

// Include database connection
require_once '../config/db.php';

// Create a new record
if (isset($_POST['submit'])) {
    $name = $_POST['name'];
    $description = $_POST['description'];
    $amount = $_POST['amount'];

    // Validate input
    if (empty($name) || empty($description) || empty($amount)) {
        $error = 'Please fill in all fields';
    } else {
        // Insert record into database
        $sql = "INSERT INTO استثمارات (name, description, amount) VALUES ('$name', '$description', '$amount')";
        $result = mysqli_query($conn, $sql);

        if ($result) {
            $success = 'Record created successfully';
            header('Location: list_استثمارات.php');
            exit;
        } else {
            $error = 'Error creating record';
        }
    }
}

// Include header
require_once '../includes/header.php';

?>

<!-- Create investment form -->
<div class="max-w-md mx-auto p-4 bg-white rounded-lg shadow-md">
    <h2 class="text-slate-900 text-lg font-bold mb-4">Create New Investment</h2>
    <form id="create-investment-form" method="post">
        <div class="mb-4">
            <label for="name" class="block text-slate-900 text-sm font-bold mb-2">Name:</label>
            <input type="text" id="name" name="name" class="block w-full p-2 pl-10 text-sm text-slate-900 bg-gray-100 rounded-lg focus:outline-none focus:ring-indigo-500 focus:border-indigo-500" required>
        </div>
        <div class="mb-4">
            <label for="description" class="block text-slate-900 text-sm font-bold mb-2">Description:</label>
            <textarea id="description" name="description" class="block w-full p-2 pl-10 text-sm text-slate-900 bg-gray-100 rounded-lg focus:outline-none focus:ring-indigo-500 focus:border-indigo-500" required></textarea>
        </div>
        <div class="mb-4">
            <label for="amount" class="block text-slate-900 text-sm font-bold mb-2">Amount:</label>
            <input type="number" id="amount" name="amount" class="block w-full p-2 pl-10 text-sm text-slate-900 bg-gray-100 rounded-lg focus:outline-none focus:ring-indigo-500 focus:border-indigo-500" required>
        </div>
        <button type="submit" name="submit" class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded-lg">Create Investment</button>
    </form>
    <?php if (isset($error)) : ?>
        <p class="text-red-500 text-sm mt-2"><?= $error ?></p>
    <?php elseif (isset($success)) : ?>
        <p class="text-green-500 text-sm mt-2"><?= $success ?></p>
    <?php endif; ?>
</div>

<!-- Include footer -->
<?php require_once '../includes/footer.php'; ?>


**create_استثمارات.js**
javascript
$(document).ready(function() {
    $('#create-investment-form').submit(function(e) {
        e.preventDefault();
        var formData = $(this).serialize();
        $.ajax({
            type: 'POST',
            url: '../backend/استثمارات.php',
            data: formData,
            success: function(response) {
                if (response.success) {
                    window.location.href = 'list_استثمارات.php';
                } else {
                    $('#error-message').html(response.error);
                }
            }
        });
    });
});


**Note:** Make sure to replace `../backend/استثمارات.php` with the actual URL of your backend script. Also, this code assumes that you have a database connection established and a table named `استثمارات` with columns `name`, `description`, and `amount`.