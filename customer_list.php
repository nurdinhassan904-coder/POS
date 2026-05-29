<?php
$conn = new mysqli("localhost", "root", "", "hes_hotel_db");
$res = $conn->query("SELECT * FROM customers ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: sans-serif; padding: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 12px; border: 1px solid #eee; text-align: left; }
        th { background: #2d8e47; color: white; }
        .vip-tag { background: #ffd700; color: #000; padding: 3px 8px; border-radius: 4px; font-weight: bold; font-size: 12px; }
    </style>
</head>
<body>
    <h2>Orodha ya Wateja (Whistling Woods Hotel)</h2>
    <table>
        <tr>
            <th>Jina</th>
            <th>Simu</th>
            <th>Aina</th>
            <th>Points</th>
            <th>Action</th>
        </tr>
        <?php while($row = $res->fetch_assoc()): ?>
        <tr>
            <td><?php echo $row['full_name']; ?></td>
            <td><?php echo $row['phone']; ?></td>
            <td><?php echo ($row['customer_type'] == 'VIP') ? '<span class="vip-tag">VIP</span>' : 'Regular'; ?></td>
            <td><b><?php echo $row['loyalty_points']; ?></b></td>
            <td><a href="view_history.php?id=<?php echo $row['id']; ?>" style="color:#2d8e47; text-decoration:none;">View History →</a></td>
        </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>