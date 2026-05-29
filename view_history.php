<?php
$conn = new mysqli("localhost", "root", "", "hes_hotel_db");

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$c_res = $conn->query("SELECT * FROM customers WHERE id = $id");
$customer = $c_res->fetch_assoc();

if (!$customer) {
    die("<h3 style='color:red; text-align:center;'>Kosa: Mteja hajapatikana! Tafadhali rudi kwenye orodha.</h3>");
}

$sales = $conn->query("SELECT * FROM sales WHERE customer_id = $id ORDER BY sale_date DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: sans-serif; padding: 20px; background: #f9f9f9; }
        .profile { background: white; padding: 25px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; background: white; }
        th, td { padding: 12px; border-bottom: 1px solid #eee; text-align: left; }
        th { background: #f4f4f4; }
    </style>
</head>
<body>
    <div class="profile">
        <h2 style="margin:0; color:#2d8e47;">👤 <?php echo strtoupper($customer['full_name']); ?></h2>
        <p><b>Simu:</b> <?php echo $customer['phone']; ?> | <b>Aina:</b> <?php echo $customer['customer_type']; ?></p>
        <p><b>Anwani:</b> <?php echo $customer['address']; ?> | <b>Points:</b> <span style="font-size:18px; color:green;"><?php echo $customer['loyalty_points']; ?></span></p>
    </div>

    <h3>Historia ya Manunuzi</h3>
    <table>
        <tr>
            <th>Tarehe</th>
            <th>Kiasi Alicholipa</th>
            <th>Risiti #</th>
        </tr>
        <?php while($s = $sales->fetch_assoc()): ?>
        <tr>
            <td><?php echo $s['sale_date']; ?></td>
            <td>Tsh <?php echo number_format($s['total_price']); ?>/-</td>
            <td>#<?php echo $s['id']; ?></td>
        </tr>
        <?php endwhile; ?>
    </table>
    <br>
    <a href="customer_list.php" style="text-decoration:none; color:#666;">← Rudi Kwenye Orodha</a>
</body>
</html>