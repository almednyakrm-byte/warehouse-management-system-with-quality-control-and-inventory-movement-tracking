<?php
// Session validation
session_start();
if (!isset($_SESSION['authenticated'])) {
    header('Location: login.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventory Movement</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body>
    <header class="bg-gray-700 text-white p-4 flex justify-between">
        <a href="index.php" class="text-blue-500 hover:text-blue-700">Back to Index</a>
        <span>Welcome, <?php echo $_SESSION['username']; ?></span>
        <a href="logout.php" class="text-blue-500 hover:text-blue-700">Logout</a>
    </header>
    <main class="p-4">
        <h1 class="text-2xl text-gray-700 mb-4">Inventory Movement</h1>
        <div class="flex justify-between mb-4">
            <button class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                <a href="create_inventory-movement.php" class="text-white">Add New Item</a>
            </button>
            <input type="search" id="search" class="px-4 py-2 border border-gray-400 rounded" placeholder="Search...">
        </div>
        <table id="inventory-movement-table" class="w-full table-auto border border-gray-400">
            <thead class="bg-gray-100">
                <tr>
                    <th class="px-4 py-2 border border-gray-400">ID</th>
                    <th class="px-4 py-2 border border-gray-400">Name</th>
                    <th class="px-4 py-2 border border-gray-400">Actions</th>
                </tr>
            </thead>
            <tbody id="table-body">
                <!-- Table data will be populated here -->
            </tbody>
        </table>
    </main>

    <script>
        // Fetch API to get inventory movement records
        fetch('../backend/inventory-movement.php')
            .then(response => response.json())
            .then(data => {
                const tableBody = document.getElementById('table-body');
                data.forEach(record => {
                    const row = document.createElement('tr');
                    row.innerHTML = `
                        <td class="px-4 py-2 border border-gray-400">${record.id}</td>
                        <td class="px-4 py-2 border border-gray-400">${record.name}</td>
                        <td class="px-4 py-2 border border-gray-400">
                            <a href="edit_inventory-movement.php?id=${record.id}" class="text-blue-500 hover:text-blue-700">Edit</a>
                            <button class="text-blue-500 hover:text-blue-700" onclick="deleteRecord(${record.id})">Delete</button>
                        </td>
                    `;
                    tableBody.appendChild(row);
                });
            });

        // Delete record using AJAX
        function deleteRecord(id) {
            fetch('../backend/inventory-movement.php', {
                method: 'DELETE',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({ id: id })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Remove the deleted row from the table
                    const tableBody = document.getElementById('table-body');
                    const rows = tableBody.children;
                    for (let i = 0; i < rows.length; i++) {
                        if (rows[i].children[0].textContent == id) {
                            tableBody.removeChild(rows[i]);
                            break;
                        }
                    }
                }
            });
        }

        // Search bar filtering
        const searchInput = document.getElementById('search');
        searchInput.addEventListener('input', () => {
            const searchValue = searchInput.value.toLowerCase();
            const rows = document.getElementById('table-body').children;
            for (let i = 0; i < rows.length; i++) {
                const row = rows[i];
                const rowText = row.textContent.toLowerCase();
                if (rowText.includes(searchValue)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            }
        });
    </script>
</body>
</html>