<?php
$conn = new mysqli("localhost", "root", "", "hes_hotel_db");
if ($conn->connect_error) { die("Connection Failed"); }

// 1. KUSAJILI BIDHAA MPYA
if (isset($_POST['add_product'])) {
    $name = $_POST['product_name'];
    $p_dine = $_POST['price'];
    $p_take = $_POST['price_takeaway'];
    $stock = $_POST['stock'];
    $alert = $_POST['low_stock_threshold'];
    $cat = $_POST['category'];
    $conn->query("INSERT INTO products (product_name, price, price_takeaway, stock_quantity, low_stock_threshold, category) VALUES ('$name', '$p_dine', '$p_take', '$stock', '$alert', '$cat')");
    header("Location: manage_product.php");
    exit();
}

// 2. KUONGEZA STOCK
if (isset($_POST['update_stock'])) {
    $p_id = $_POST['product_id'];
    $qty = $_POST['added_quantity'];
    $conn->query("UPDATE products SET stock_quantity = stock_quantity + $qty WHERE id = '$p_id'");
    header("Location: manage_product.php");
    exit();
}

$products = $conn->query("SELECT * FROM products ORDER BY category, product_name ASC");
?>
<!DOCTYPE html>
<html lang="sw">
<head>
    <meta charset="UTF-8">
    <title>Ghalani - HES Hotel</title>
    <style>
        body { font-family: sans-serif; background: #f4f7f6; padding: 20px; }
        .container { max-width: 1200px; margin: auto; background: white; padding: 20px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); }
        .grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 30px; }
        .card { padding: 20px; border-radius: 10px; border: 1px solid #ddd; border-top: 5px solid #34a853; }
        input, select { padding: 10px; margin-top: 10px; border: 1px solid #ccc; border-radius: 6px; width: 100%; box-sizing: border-box; }
        button { border: none; padding: 12px; margin-top: 15px; border-radius: 6px; cursor: pointer; width: 100%; font-weight: bold; color: white; background: #34a853; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 12px; border-bottom: 1px solid #eee; text-align: left; }
        .low-stock { background: #fff5f5; color: #c53030; font-weight: bold; }
    </style>
</head>
<body>
<div class="container">
    <h2>🏨 Hotel Store Management</h2>
    <div class="grid">
        <div class="card">
            <strong>+ Sajili Bidhaa Mpya</strong>
            <form method="POST">
                <input type="text" name="product_name" placeholder="Jina la Bidhaa" required>
                <select name="category" required>
                    <option value="Chakula">Chakula</option>
                    <option value="Vinywaji">Vinywaji</option>
                    <option value="Malazi">Malazi</option>
                </select>
                <div style="display:flex; gap:5px;">
                    <input type="number" name="price" placeholder="Bei (Kula)" required>
                    <input type="number" name="price_takeaway" placeholder="Bei (Kufunga)" required>
                </div>
                <div style="display:flex; gap:5px;">
                    <input type="number" name="stock" placeholder="Stock ya Sasa" required>
                    <input type="number" name="low_stock_threshold" placeholder="Tahadhari (Alert)" required>
                </div>
                <button type="submit" name="add_product">SAJILI</button>
            </form>
        </div>
        <div class="card" style="border-top-color:#1a73e8;">
            <strong>+ Ongeza Stock</strong>
            <form method="POST">
                <select name="product_id" required>
                    <option value="">-- Chagua Bidhaa --</option>
                    <?php 
                    $p_list = $conn->query("SELECT * FROM products ORDER BY product_name ASC");
                    while($p = $p_list->fetch_assoc()) { echo "<option value='".$p['id']."'>".$p['product_name']."</option>"; }
                    ?>
                </select>
                <input type="number" name="added_quantity" placeholder="Idadi ya Kuongeza" required>
                <button type="submit" name="update_stock" style="background:#