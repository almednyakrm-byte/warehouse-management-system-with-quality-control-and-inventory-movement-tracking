<?php
// create_inventory-movement.php
session_start();
if (!isset($_SESSION['logged_in'])) {
    header('Location: login.php');
    exit;
}

include_once '../config.php';

$mod_slug = 'inventory-movement';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Inventory Movement</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body>
    <div class="max-w-md mx-auto p-4 bg-white rounded-md shadow-md mt-10">
        <h2 class="text-lg font-bold text-gray-700">Create Inventory Movement</h2>
        <form id="create-inventory-movement-form">
            <div class="mt-4">
                <label for="product_id" class="block text-gray-700">Product ID</label>
                <input type="text" id="product_id" name="product_id" class="block w-full p-2 mt-1 text-gray-700 border border-gray-300 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500">
            </div>
            <div class="mt-4">
                <label for="warehouse_id" class="block text-gray-700">Warehouse ID</label>
                <input type="text" id="warehouse_id" name="warehouse_id" class="block w-full p-2 mt-1 text-gray-700 border border-gray-300 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500">
            </div>
            <div class="mt-4">
                <label for="movement_type" class="block text-gray-700">Movement Type</label>
                <select id="movement_type" name="movement_type" class="block w-full p-2 mt-1 text-gray-700 border border-gray-300 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                    <option value="in">In</option>
                    <option value="out">Out</option>
                </select>
            </div>
            <div class="mt-4">
                <label for="quantity" class="block text-gray-700">Quantity</label>
                <input type="number" id="quantity" name="quantity" class="block w-full p-2 mt-1 text-gray-700 border border-gray-300 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500">
            </div>
            <div class="mt-4">
                <label for="date" class="block text-gray-700">Date</label>
                <input type="date" id="date" name="date" class="block w-full p-2 mt-1 text-gray-700 border border-gray-300 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500">
            </div>
            <button type="submit" class="w-full p-2 mt-4 text-white bg-blue-500 rounded-md hover:bg-blue-700 focus:outline-none focus:ring-blue-500 focus:border-blue-500">Create</button>
        </form>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#create-inventory-movement-form').submit(function(e) {
                e.preventDefault();
                $.ajax({
                    type: 'POST',
                    url: '../backend/inventory-movement.php',
                    data: $(this).serialize(),
                    success: function() {
                        window.location.href = 'list_<?php echo $mod_slug; ?>.php';
                    }
                });
            });
        });
    </script>
</body>
</html>