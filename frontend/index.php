<?php
session_start();
if (!isset($_SESSION['authenticated'])) {
    header('Location: login.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>نظام إدارة مخازن</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="h-screen bg-gray-700 flex justify-center items-center">
    <div class="glassmorphism-card w-11/12 h-5/6 rounded-3xl backdrop-filter backdrop-blur-lg bg-white/20">
        <div class="p-4 flex justify-between items-center">
            <h1 class="text-3xl text-blue-500 font-bold">مرحباً!</h1>
            <button class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded" onclick="logout()">تسجيل الخروج</button>
        </div>
        <div class="grid grid-cols-4 gap-4 p-4">
            <div class="glassmorphism-card rounded-2xl p-4">
                <h2 class="text-2xl text-blue-500 font-bold" id="total-products">0</h2>
                <p class="text-gray-200">إجمالي المنتجات</p>
            </div>
            <div class="glassmorphism-card rounded-2xl p-4">
                <h2 class="text-2xl text-blue-500 font-bold" id="total-warehouses">0</h2>
                <p class="text-gray-200">إجمالي المخازن</p>
            </div>
            <div class="glassmorphism-card rounded-2xl p-4">
                <h2 class="text-2xl text-blue-500 font-bold" id="total-quality-control">0</h2>
                <p class="text-gray-200">إجمالي عمليات مراقبة الجودة</p>
            </div>
            <div class="glassmorphism-card rounded-2xl p-4">
                <h2 class="text-2xl text-blue-500 font-bold" id="total-inventory-movement">0</h2>
                <p class="text-gray-200">إجمالي حركة المخزون</p>
            </div>
        </div>
        <div class="grid grid-cols-4 gap-4 p-4">
            <a href="products.php" class="glassmorphism-card rounded-2xl p-4 hover:scale-105 transition duration-300">
                <h2 class="text-2xl text-blue-500 font-bold">إدارة المنتجات</h2>
            </a>
            <a href="warehouses.php" class="glassmorphism-card rounded-2xl p-4 hover:scale-105 transition duration-300">
                <h2 class="text-2xl text-blue-500 font-bold">إدارة المخازن</h2>
            </a>
            <a href="quality_control.php" class="glassmorphism-card rounded-2xl p-4 hover:scale-105 transition duration-300">
                <h2 class="text-2xl text-blue-500 font-bold">مراقبة الجودة</h2>
            </a>
            <a href="inventory_movement.php" class="glassmorphism-card rounded-2xl p-4 hover:scale-105 transition duration-300">
                <h2 class="text-2xl text-blue-500 font-bold">حركة المخزون</h2>
            </a>
        </div>
    </div>

    <script>
        function logout() {
            window.location.href = 'logout.php';
        }

        fetch('api/stats.php')
            .then(response => response.json())
            .then(data => {
                document.getElementById('total-products').innerText = data.totalProducts;
                document.getElementById('total-warehouses').innerText = data.totalWarehouses;
                document.getElementById('total-quality-control').innerText = data.totalQualityControl;
                document.getElementById('total-inventory-movement').innerText = data.totalInventoryMovement;
            });
    </script>
</body>
</html>