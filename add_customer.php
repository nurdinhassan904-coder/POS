<?php
$conn = new mysqli("localhost", "root", "", "hes_hotel_db");

$message = "";

if (isset($_POST['hifadhi'])) {
    $name = trim($conn->real_escape_string($_POST['name']));
    $phone = trim($conn->real_escape_string($_POST['phone']));
    $address = trim($conn->real_escape_string($_POST['address']));
    $email = trim($conn->real_escape_string($_POST['email']));
    $type = $_POST['type'];

    if (!empty($phone)) {
        // Kagua kama namba ipo
        $check = $conn->query("SELECT id FROM customers WHERE phone = '$phone'");
        
        if ($check && $check->num_rows > 0) {
            $message = "<div style='background:#f8d7da; color:#721c24; padding:15px; border-radius:8px;'>❌ Namba $phone tayari imesajiliwa!</div>";
        } else {
            // Jaribu kuingiza data
            $sql = "INSERT INTO customers (full_name, phone, address, email, customer_type) 
                    VALUES ('$name', '$phone', '$address', '$email', '$type')";
            
            if ($conn->query($sql)) {
                $message = "<div style='background:#d4edda; color:#155724; padding:15px; border-radius:8px;'>✅ Safi! Mteja $name amesajiliwa.</div>";
            } else {
                // Hapa itakuambia kama bado kuna column imepungua
                $message = "<div style='background:#fff3cd; color:#856404; padding:15px; border-radius:8px;'>⚠️ Hitilafu: " . $conn->error . "</div>";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: sans-serif; background: #f0f2f5; display: flex; justify-content: center; padding: 40px; }
        .card { background: white; width: 480px; padding: 30px; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); border-top: 6px solid #2d8e47; }
        input, select { width: 100%; padding: 12px; margin: 10px 0 20px; border: 1px solid #ddd; border-radius: 8px; box-sizing: border-box; }
        button { width: 100%; padding: 15px; background: #2d8e47; color: white; border: none; border-radius: 8px; cursor: pointer; font-weight: bold; }
    </style>
</head>
<body>
<div class="card">
    <h2 style="text-align:center; color:#333;">FRONT DESK: Sajili Mteja</h2>
    <?php echo $message; ?>
    <form method="POST">
        <input type="text" name="name" placeholder="Jina Kamili" required>
        <input type="text" name="phone" placeholder="Namba ya Simu" required>
        <input type="text" name="address" placeholder="Anwani (Mfano: Morogoro)">
        <input type="email" name="email" placeholder="Email (Kama anayo)">
        <select name="type">
            <option value="Regular">Regular Customer</option>
            <option value="VIP">VIP Customer</option>
        </select>
        <button type="submit" name="hifadhi">HIFADHI TAARIFA</button>
    </form>
</div>
</body>
</html>