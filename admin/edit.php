<?php
session_start();
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: admin_login.php");
    exit;
}
?>
<?php
include("../config.php");
$id = $_GET['id'];
$product = $conn->query("SELECT * FROM products WHERE id=$id")->fetch_assoc();

if(isset($_POST['submit'])){
    $name = $_POST['name'];
    $brand = $_POST['brand'];
    $price = $_POST['price'];
    $description = $_POST['description'];
    $sizes = isset($_POST['sizes']) ? implode(",", $_POST['sizes']) : "";
    $stock = $_POST['stock']; // new stock field

    $updates = [];
    for($i=1;$i<=4;$i++){
        if(!empty($_FILES["image$i"]['name'])){
            $path = "img/products/" . time()."_".$_FILES["image$i"]['name'];
            move_uploaded_file($_FILES["image$i"]['tmp_name'], "../".$path);
            $updates[] = "image$i='$path'";
        }
    }

    $sql = "UPDATE products SET 
                name='$name',
                brand='$brand',
                price='$price',
                description='$description',
                sizes='$sizes',
                stock='$stock'"; // include stock in update
    if(!empty($updates)) {
        $sql .= ", ".implode(",", $updates);
    }
    $sql .= " WHERE id=$id";
    
    if($conn->query($sql)){
        header("Location: index.php");
    } else {
        echo "Error: ".$conn->error;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Product</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: #eef2f7;
            margin: 0;
            padding: 0;
            color: #333;
        }
        header {
            background: #007bff;
            color: white;
            padding: 15px 30px;
            font-size: 20px;
            font-weight: bold;
            letter-spacing: 1px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.15);
        }
        .container {
            max-width: 700px;
            margin: 40px auto;
            background: #fff;
            padding: 35px 40px;
            border-radius: 12px;
            box-shadow: 0 6px 20px rgba(0,0,0,0.12);
        }
        h2 {
            text-align: center;
            margin-bottom: 25px;
            color: #222;
        }
        label {
            font-weight: 600;
            margin-top: 12px;
            display: block;
            color: #444;
        }
        input[type="text"],
        input[type="number"],
        textarea,
        input[type="file"] {
            width: 100%;
            padding: 12px;
            margin-top: 6px;
            margin-bottom: 18px;
            border: 1px solid #ccc;
            border-radius: 8px;
            transition: border 0.3s ease, box-shadow 0.3s ease;
        }
        input:focus, textarea:focus {
            border-color: #007bff;
            box-shadow: 0 0 6px rgba(0,123,255,0.3);
            outline: none;
        }
        textarea {
            height: 100px;
            resize: vertical;
        }
        .sizes {
            margin: 10px 0 18px;
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
        }
        .sizes label {
            font-weight: normal;
            background: #f4f4f4;
            padding: 6px 12px;
            border-radius: 6px;
            cursor: pointer;
            transition: 0.3s;
        }
        .sizes input {
            margin-right: 6px;
        }
        .sizes label:hover {
            background: #e2e6ea;
        }
        .images-preview {
            margin: 15px 0;
        }
        .images-preview img {
            width: 90px;
            margin: 6px;
            border-radius: 6px;
            border: 1px solid #ddd;
            transition: transform 0.3s;
        }
        .images-preview img:hover {
            transform: scale(1.05);
        }
        button {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg,#007bff,#0056b3);
            color: #fff;
            font-size: 16px;
            font-weight: bold;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: 0.3s ease;
        }
        button:hover {
            background: linear-gradient(135deg,#0056b3,#004099);
        }
    </style>
</head>
<body>
    <header>Admin Dashboard – Edit Product</header>
    <div class="container">
        <h2>✏️ Edit Product</h2>
        <form method="post" enctype="multipart/form-data">
            <label>Product Name</label>
            <input type="text" name="name" value="<?= $product['name'] ?>" required>

            <label>Brand</label>
            <input type="text" name="brand" value="<?= $product['brand'] ?>">

            <label>Price ($)</label>
            <input type="number" step="0.01" name="price" value="<?= $product['price'] ?>" required>

            <label>Stock</label>
            <input type="number" name="stock" value="<?= $product['stock'] ?>" required>

            <label>Description</label>
            <textarea name="description"><?= $product['description'] ?></textarea>

            <label>Available Sizes</label>
            <?php $sizes = explode(",", $product['sizes']); ?>
            <div class="sizes">
                <label><input type="checkbox" name="sizes[]" value="Small" <?= in_array("Small",$sizes)?'checked':'' ?>> Small</label>
                <label><input type="checkbox" name="sizes[]" value="Medium" <?= in_array("Medium",$sizes)?'checked':'' ?>> Medium</label>
                <label><input type="checkbox" name="sizes[]" value="Large" <?= in_array("Large",$sizes)?'checked':'' ?>> Large</label>
                <label><input type="checkbox" name="sizes[]" value="XL" <?= in_array("XL",$sizes)?'checked':'' ?>> XL</label>
                <label><input type="checkbox" name="sizes[]" value="XXL" <?= in_array("XXL",$sizes)?'checked':'' ?>> XXL</label>
            </div>

            <label>Current Images</label>
            <div class="images-preview">
    <?php 
        if($product["image"]) echo "<img src='../{$product["image"]}' alt='Product Image'>";
        for($i=2;$i<=4;$i++){ 
            if($product["image$i"]) echo "<img src='../{$product["image$i"]}' alt='Product Image'>";
        }
    ?>
            </div>

            <label>Update Images</label>
            <input type="file" name="image1">
            <input type="file" name="image2">
            <input type="file" name="image3">
            <input type="file" name="image4">

            <button type="submit" name="submit">💾 Update Product</button>
        </form>
    </div>
</body>
</html>