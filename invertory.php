<?php 
include('db.php'); // Inatumia db.php yako ya localhost

$message = "";

// Ongeza bidhaa
if (isset($_POST['add_product'])) {
    $name = $_POST['product_name'];
    $price = $_POST['price'];
    $qty = $_POST['stock_quantity'];

    $sql = "INSERT INTO invertory (product_name, price, stock_quantity) VALUES ('$name', '$price', '$qty')";
    if ($conn->query($sql)) {
        $message = "<p style='color:green;'>✅ Bidhaa imeongezwa!</p>";
    } else {
        $message = "<p style='color:red;'>❌ Kosa: " . $conn->error . "</p>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Stoku ya Bidhaa - HES POS</title>
    <style>
        body { font-family: Arial; padding: 20px; }
        .nav { margin-bottom: 20px; }
        .nav a { margin-right: 15px; text-decoration: none; color: #007bff; font-weight: bold; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        th { background: #f4f4f4; }
        .form-box { width: 350px; background: #f9f9f9; padding: 20px; border: 1px solid #ddd; border-radius: 5px; }
        input { width: 100%; padding: 8px; margin: 10px 0; box-sizing: border-box; }
        button { background: #28a745; color: white; border: none; padding: 10px; width: 100%; cursor: pointer; }
    </style>
</head>
<body>

    <div class="nav">
        <a href="invertory.php">Angalia Stoo</a>
        <a href="make_sale.php">Mauzo Mapya</a>
    </div>

    <h2>Usimamizi wa Stoo (Invertory)</h2>
    
    <div class="form-box">
        <h4>Ongeza Bidhaa Mpya</h4>
        <?php echo $message; ?>
        <form method="POST">
            <input type="text" name="product_name" placeholder="Jina la Bidhaa" required>
            <input type="number" name="price" placeholder="Bei (Tsh)" required>
            <input type="number" name="stock_quantity" placeholder="Idadi iliyopo" required>
            <button type="submit" name="add_product">WEKA STOO</button>
        </form>
    </div>

    <h3>Orodha ya Bidhaa</h3>
    <table>
        <tr>
            <th>Bidhaa</th>
            <th>Bei</th>
            <th>Stoo</th>
        </tr>
        <?php 
        $res = $conn->query("SELECT * FROM invertory");
        while($row = $res->fetch_assoc()) {
            echo "<tr>
                    <td>".$row['product_name']."</td>
                    <td>".number_format($row['price'])."</td>
                    <td>".$row['stock_quantity']."</td>
                  </tr>";
        }
        ?>
    </table>

</body>
</html>