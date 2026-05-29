<?php
$conn = new mysqli("localhost", "root", "", "hes_hotel_db");
$res = $conn->query("SELECT * FROM rooms");
?>
<!DOCTYPE html>
<html>
<head>
    <style>
        .grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(150px, 1fr)); gap: 15px; padding: 20px; }
        .room-card { padding: 20px; text-align: center; border-radius: 10px; color: white; font-weight: bold; }
        .available { background: #2d8e47; }
        .occupied { background: #e74c3c; }
        .cleaning { background: #f39c12; }
    </style>
</head>
<body>
    <h2 style="padding-left:20px;">Hali ya Vyumba - Whistling Woods</h2>
    <div class="grid">
        <?php while($r = $res->fetch_assoc()): ?>
            <div class="room-card <?php echo strtolower($r['status']); ?>">
                Room <?php echo $r['room_number']; ?><br>
                <small><?php echo $r['room_type']; ?></small><br><br>
                <?php echo $r['status']; ?>
            </div>
        <?php endwhile; ?>
    </div>
</body>
</html>