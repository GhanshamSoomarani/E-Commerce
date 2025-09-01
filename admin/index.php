<?php
include("../config.php");
$result = $conn->query("SELECT * FROM products");
?>
<?php
session_start();
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: admin_login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Admin - Manage Products</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            margin: 0;
            padding: 0;
            background: #f4f6f9;
            color: #333;
        }

        header {
            background: #007bff;
            color: #fff;
            padding: 20px 40px;
            font-size: 22px;
            font-weight: bold;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.15);
        }

        .container {
            max-width: 1200px;
            margin: 30px auto;
            background: #fff;
            padding: 25px 30px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        h1 {
            margin-bottom: 20px;
            color: #222;
        }

        .btn {
            padding: 8px 16px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            transition: 0.3s;
        }

        .btn.add {
            background: #007bff;
            color: #fff;
        }

        .btn.add:hover {
            background: #0056b3;
        }

        .btn.edit {
            background: #28a745;
            color: #fff;
        }

        .btn.edit:hover {
            background: #1e7e34;
        }

        .btn.delete {
            background: #dc3545;
            color: #fff;
        }

        .btn.delete:hover {
            background: #b21f2d;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            border-radius: 10px;
            overflow: hidden;
        }

        th,
        td {
            padding: 12px;
            text-align: center;
            vertical-align: middle;
        }

        th {
            background: #343a40;
            color: #fff;
        }

        tr:nth-child(even) {
            background: #f8f9fa;
        }

        tr:hover {
            background: #eef3f7;
        }

        td img {
            width: 70px;
            height: 70px;
            object-fit: cover;
            border-radius: 8px;
            border: 1px solid #ddd;
        }

        .images {
            display: flex;
            justify-content: center;
            gap: 5px;
        }

        .actions {
            display: flex;
            justify-content: center;
            align-items: center;
            /* vertically center the buttons */
            gap: 10px;
            height: 100%;
            /* make it take full height of the row */
        }

        td {
            padding: 12px;
            text-align: center;
            vertical-align: middle;
            /* important for centering */
        }

        .logout-btn {
            display: inline-block;
            background: #dc3545;
            color: #fff;
            /* padding: 10px 20px; */
            border-radius: 5px;
            text-decoration: none;
        }

        .logout-btn:hover {
            background: #b21f2d;
        }
    </style>
</head>

<body>
    <header>Admin Dashboard – Manage Products</header>
    <div class="container">
        <h1>Product List</h1>
        <a href="add.php" class="btn add">+ Add New Product</a>
        <a href="admin_logout.php" class="btn logout-btn">Logout</a>
        <table>
            <tr>
                <th>Name</th>
                <th>Brand</th>
                <th>Price</th>
                <th>Stock</th>
                <th>Sizes</th>
                <th>Images</th>
                <th>Actions</th>
            </tr>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= htmlspecialchars($row['name']) ?></td>
                    <td><?= htmlspecialchars($row['brand']) ?></td>
                    <td>$<?= number_format($row['price'], 2) ?></td>
                    <td><?= intval($row['stock']) ?></td>
                    <td><?= htmlspecialchars($row['sizes']) ?></td>
                    <td class="images">
                        <?php for ($i = 1; $i <= 4; $i++):
                            $img = $row['image' . ($i == 1 ? '' : $i)];
                            if ($img): ?>
                                <img src="../<?= $img ?>" alt="<?= htmlspecialchars($row['name']) ?>">
                        <?php endif;
                        endfor; ?>
                    </td>
                    <td>
                        <a href="edit.php?id=<?= $row['id'] ?>" class="btn edit">✏ Edit</a>
                        <a href="delete.php?id=<?= $row['id'] ?>" class="btn delete" onclick="return confirm('Delete this product?');">🗑 Delete</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        </table>
    </div>
</body>

</html>