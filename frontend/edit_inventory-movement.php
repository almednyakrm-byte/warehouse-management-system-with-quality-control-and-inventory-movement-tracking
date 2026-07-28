<?php
// Session validation
session_start();
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

// Get id from URL
$id = $_GET['id'];

// Include database connection
require_once '../backend/db.php';

// Check if id is valid
if (empty($id)) {
    header('Location: list_inventory-movement.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Inventory Movement</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body>
    <div class="max-w-5xl mx-auto p-4 sm:p-6 md:p-8 bg-gray-100 rounded-md shadow-md mt-10">
        <h2 class="text-3xl text-gray-700 font-bold mb-4">Edit Inventory Movement</h2>
        <form id="edit-inventory-movement-form">
            <div class="mb-4">
                <label for="movement_date" class="block text-gray-700 text-sm font-bold mb-2">Movement Date</label>
                <input type="date" id="movement_date" name="movement_date" class="block w-full p-2 bg-gray-100 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            <div class="mb-4">
                <label for="product_id" class="block text-gray-700 text-sm font-bold mb-2">Product ID</label>
                <input type="text" id="product_id" name="product_id" class="block w-full p-2 bg-gray-100 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            <div class="mb-4">
                <label for="quantity" class="block text-gray-700 text-sm font-bold mb-2">Quantity</label>
                <input type="number" id="quantity" name="quantity" class="block w-full p-2 bg-gray-100 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            <div class="mb-4">
                <label for="type" class="block text-gray-700 text-sm font-bold mb-2">Type</label>
                <select id="type" name="type" class="block w-full p-2 bg-gray-100 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="in">In</option>
                    <option value="out">Out</option>
                </select>
            </div>
            <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-md">Update</button>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
    <script>
        $(document).ready(function() {
            // Fetch existing record details
            $.ajax({
                type: 'GET',
                url: '../backend/inventory-movement.php?id=<?php echo $id; ?>',
                dataType: 'json',
                success: function(data) {
                    // Populate form fields
                    $('#movement_date').val(data.movement_date);
                    $('#product_id').val(data.product_id);
                    $('#quantity').val(data.quantity);
                    $('#type').val(data.type);
                }
            });

            // Submit form
            $('#edit-inventory-movement-form').submit(function(e) {
                e.preventDefault();
                $.ajax({
                    type: 'PUT',
                    url: '../backend/inventory-movement.php',
                    data: {
                        id: <?php echo $id; ?>,
                        movement_date: $('#movement_date').val(),
                        product_id: $('#product_id').val(),
                        quantity: $('#quantity').val(),
                        type: $('#type').val()
                    },
                    success: function(data) {
                        window.location.href = 'list_inventory-movement.php';
                    }
                });
            });
        });
    </script>
</body>
</html>