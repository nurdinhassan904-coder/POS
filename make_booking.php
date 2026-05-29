<?php
$conn = new mysqli("localhost", "root", "", "hes_hotel_db");

$rooms = $conn->query("SELECT * FROM rooms WHERE status = 'Available'");
$customers = $conn->query("SELECT id, full_name FROM customers");

if (isset($_POST['book'])) {
    $cust_id = $_POST['customer_id'];
    $room_id = $_POST['room_id'];
    $check_in = $_POST['check_in'];
    $check_out = $_POST['check_out'];
    
    // Piga hesabu ya siku
    $date1 = new DateTime($check_in);
    $date2 = new DateTime($check_out);
    $days = $date1->diff($date2)->format("%a");
    
    // Pata bei ya chumba
    $room_info = ($conn->query("SELECT price_per_night FROM rooms WHERE id = $room_id"))->fetch_assoc();
    $total = $days * $room_info['price_per_night'];

    // Ingiza kwenye Booking
    $sql = "INSERT INTO bookings (customer_id, room_id, check_in, check_out, total_amount) 
            VALUES ('$cust_id', '$room_id', '$check_in', '$check_out', '$total')";
    
    if ($conn->query($sql)) {
        // Badilisha hali ya chumba kuwa Occupied
        $conn->query("UPDATE rooms SET status = 'Occupied' WHERE id = $room_id");
        echo "<div style='background:green; color:white; padding:10px; text-align:center;'>✅ Booking Imekamilika! Jumla: Tsh ".number_format($total)."/-</div>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: sans-serif; background: #f4f4f4; padding: 20px; }
        .booking-box { background: white; max-width: 500px; margin: auto; padding: 30px; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
        input, select { width: 100%; padding: 12px; margin: 10px 0 20px; border: 1px solid #ddd; border-radius: 5px; }
        button { width: 100%; padding: 15px; background: #2d8e47; color: white; border: none; border-radius: 5px; cursor: pointer; font-weight: bold; }
    </style>
</head>
<body>
<div class="booking-box">
    <h2 style="text-align:center; color:#2d8e47;">🏨 New Reservation</h2>
    <form method="POST">
        <label>Mteja:</label>
        <select name="customer_id" required>
            <?php while($c = $customers->fetch_assoc()): ?>
                <option value="<?php echo $c['id']; ?>"><?php echo $c['full_name']; ?></option>
            <?php endwhile; ?>
        </select>

        <label>Chumba (Available):</label>
        <select name="room_id" required>
            <?php while($r = $rooms->fetch_assoc()): ?>
                <option value="<?php echo $r['id']; ?>">Room <?php echo $r['room_number']; ?> (<?php echo $r['room_type']; ?>) - <?php echo number_format($r['price_per_night']); ?>/-</option>
            <?php endwhile; ?>
        </select>

        <label>Check-in Date:</label>
        <input type="date" name="check_in" min="<?php echo date('Y-m-d'); ?>" required>

        <label>Check-out Date:</label>
        <input type="date" name="check_out" required>

        <button type="submit" name="book">HIFADHI BOOKING</button>
    </form>
</div>
</body>
</html>