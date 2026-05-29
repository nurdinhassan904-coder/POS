<?php
$conn = new mysqli("localhost", "root", "", "hes_hotel_db");

if(isset($_POST['add_combo'])) {
    $name = $_POST['combo_name'];
    $items = $_POST['items']; // Maelezo ya nini kimo ndani
    $price = $_POST['price'];
    
    $conn->query("INSERT INTO combos (combo_name, items_included, combo_price) VALUES ('$name', '$items', '$price')");
    echo "<script>alert('Combo Imeundwa!');</script>";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Combo Meals - HES</title>
    <style>
        body { font-family: sans-serif; background: #f4f7f6; padding: 20px; }
        .card { background: white; padding: 20px; border-radius: 8px; max-width: 500px; margin: auto; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        input, textarea { width: 100%; padding: 10px; margin-top: 10px; border: 1px solid #ccc; border-radius: 5px; box-sizing: border-box; }
        button { background: #e67e22; color: white; border: none; padding: 15px; width: 100%; margin-top: 15px; border-radius: 5px; cursor: pointer; font-weight: bold; }
    </style>
</head>
<body>

<div class="card">
    <h3 style="color:#e67e22; text-align:center;">🍔 UNDA COMBO MEAL</h3>
    <form method="POST">
        <label>Jina la Combo:</label>
        <input type="text" name="combo_name" placeholder="Mfano: Super Breakfast Combo" required>
        
        <label>Bidhaa zilizomo (Maelezo):</label>
        <textarea name="items" placeholder="Mfano: Chai, Mayai 2, Mkate" rows="3" required></textarea>
        
        <label>Bei ya Combo (Tsh):</label>
        <input type="number" name="price" placeholder="Mfano: 5000" required>
        
        <button type="submit" name="add_combo">SAJILI COMBO</button>
    </form>
</div>

</body>
</html>