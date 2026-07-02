<?php
// Start session
session_start();

// Session validation
if (!isset($_SESSION['logged_in'])) {
    header('Location: login.php');
    exit;
}

// Include database connection
include '../backend/db.php';

// Get module slug
$mod_slug = 'مالية';

// Set page title
$page_title = 'Create ' . $mod_slug;

// Include header
include 'header.php';
?>

<main class="h-full overflow-y-auto p-4">
    <div class="container mx-auto">
        <div class="grid w-full gap-5 md:grid-cols-2 xl:grid-cols-4">
            <div class="col-span-2">
                <h2 class="text-lg font-medium text-slate-900">Create <?php echo $mod_slug; ?></h2>
            </div>
        </div>
        <div class="mt-5">
            <form id="create-form">
                <div class="grid w-full gap-5 md:grid-cols-2 xl:grid-cols-4">
                    <div class="col-span-2">
                        <label for="name" class="block text-sm font-medium text-slate-900">Name</label>
                        <input type="text" id="name" name="name" class="block w-full rounded-lg border border-slate-300 p-2.5 text-sm text-slate-900 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    </div>
                    <div class="col-span-2">
                        <label for="description" class="block text-sm font-medium text-slate-900">Description</label>
                        <textarea id="description" name="description" class="block w-full rounded-lg border border-slate-300 p-2.5 text-sm text-slate-900 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"></textarea>
                    </div>
                    <div class="col-span-2">
                        <label for="amount" class="block text-sm font-medium text-slate-900">Amount</label>
                        <input type="number" id="amount" name="amount" class="block w-full rounded-lg border border-slate-300 p-2.5 text-sm text-slate-900 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    </div>
                    <div class="col-span-2">
                        <label for="date" class="block text-sm font-medium text-slate-900">Date</label>
                        <input type="date" id="date" name="date" class="block w-full rounded-lg border border-slate-300 p-2.5 text-sm text-slate-900 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    </div>
                </div>
                <button type="submit" class="mt-5 w-full rounded-lg bg-indigo-500 px-5 py-2.5 text-center text-sm font-medium text-white hover:bg-indigo-700 focus:outline-none focus:ring-4 focus:ring-indigo-500">Create</button>
            </form>
        </div>
    </div>
</main>

<script>
    $(document).ready(function() {
        $('#create-form').submit(function(e) {
            e.preventDefault();
            $.ajax({
                type: 'POST',
                url: '../backend/<?php echo $mod_slug; ?>.php',
                data: $(this).serialize(),
                success: function() {
                    window.location.href = 'list_<?php echo $mod_slug; ?>.php';
                }
            });
        });
    });
</script>

<?php
// Include footer
include 'footer.php';
?>