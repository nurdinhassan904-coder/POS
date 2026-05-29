<?php
$conn = new mysqli("localhost", "root", "", "hes_hotel_db");

$b_name = "HES SYSTEM";
$set_res = $conn->query("SELECT business_name FROM settings WHERE id = 1");
if ($set_res && $row = $set_res->fetch_assoc()) { $b_name = $row['business_name']; }

$today = date('Y-m-d');
$daily = ($conn->query("SELECT SUM(total_price) as t FROM sales WHERE DATE(sale_date)='$today'"))->fetch_assoc()['t'] ?? 0;
$monthly = ($conn->query("SELECT SUM(total_price) as t FROM sales WHERE MONTH(sale_date)=MONTH(CURRENT_DATE())"))->fetch_assoc()['t'] ?? 0;
?>
<!DOCTYPE html>
<html>
<head><title>Dashboard</title><style>body{font-family:sans-serif; background:#f4f4f4; padding:20px;} .grid{display:flex; gap:20px;} .card{background:white; padding:20px; border-radius:10px; flex:1; text-align:center; box-shadow:0 2px 5px rgba(0,0,0,0.1); border-top:4px solid #2d8e47;}</style></head>
<body>
    <h2>📊 <?php echo $b_name; ?> - Dashibodi</h2>
    <div class="grid">
        <div class="card"><h3>LEO</h3><p><?php echo number_format($daily); ?>/-</p></div>
        <div class="card"><h3>MWEZI HUU</h3><p><?php echo number_format($monthly); ?>/-</p></div>
    </div>
    <br><a href="settings.php" style="color:#2d8e47; text-decoration:none;">⚙️ Badilisha Jina la Biashara</a>
</body>
</html>