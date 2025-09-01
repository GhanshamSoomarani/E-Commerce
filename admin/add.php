<?php
session_start();
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: admin_login.php");
    exit;
}
?>
<?php
include("../config.php");

if(isset($_POST['submit'])){
    $name = $_POST['name'];
    $brand = $_POST['brand'];
    $price = $_POST['price'];
    $description = $_POST['description'];
    $sizes = isset($_POST['sizes']) ? implode(",", $_POST['sizes']) : "";
    $stock = $_POST['stock']; // new stock field

    // handle images
    $imagePaths = [];
    for($i=1;$i<=4;$i++){
        if(!empty($_FILES["image$i"]['name'])){
            $path = "img/products/" . time()."_".$_FILES["image$i"]['name'];
            move_uploaded_file($_FILES["image$i"]['tmp_name'], "../".$path);
            $imagePaths[$i] = $path;
        } else {
            $imagePaths[$i] = null;
        }
    }

    $sql = "INSERT INTO products (name, brand, price, description, sizes, stock, image, image2, image3, image4) 
            VALUES ('$name','$brand','$price','$description','$sizes','$stock',
            '".$imagePaths[1]."','".$imagePaths[2]."','".$imagePaths[3]."','".$imagePaths[4]."')";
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
    <title>Add Product</title>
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
        input[type="file"],
        select {
            width: 100%;
            padding: 12px;
            margin-top: 6px;
            margin-bottom: 18px;
            border: 1px solid #ccc;
            border-radius: 8px;
            transition: border 0.3s ease, box-shadow 0.3s ease;
        }
        input:focus, textarea:focus, select:focus {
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
        .sizes label:hover {
            background: #e2e6ea;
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
    <header>Admin Dashboard – Add Product</header>
    <div class="container">
        <h2>➕ Add New Product</h2>
        <form method="post" enctype="multipart/form-data">
            <label>Product Name</label>
            <input type="text" name="name" placeholder="Enter product name" required>

            <label>Brand</label>
            <input type="text" name="brand" placeholder="e.g. Adidas, Nike">

            <label>Price ($)</label>
            <input type="number" step="0.01" name="price" placeholder="Enter product price" required>

            <label>Stock</label>
            <input type="number" name="stock" placeholder="Enter available stock" required>

            <label>Description</label>
            <textarea name="description" placeholder="Enter product description"></textarea>

            <label>Available Sizes</label>
            <div class="sizes">
                <label><input type="checkbox" name="sizes[]" value="Small"> Small</label>
                <label><input type="checkbox" name="sizes[]" value="Medium"> Medium</label>
                <label><input type="checkbox" name="sizes[]" value="Large"> Large</label>
                <label><input type="checkbox" name="sizes[]" value="XL"> XL</label>
                <label><input type="checkbox" name="sizes[]" value="XXL"> XXL</label>
            </div>

            <label>Upload Product Images</label>
            <input type="file" name="image1" required>
            <input type="file" name="image2">
            <input type="file" name="image3">
            <input type="file" name="image4">

            <button type="submit" name="submit">Add Product ✅</button>
        </form>
    </div>
</body>
</html>
