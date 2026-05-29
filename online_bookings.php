<?php
include('db.php');

$message = "";

if (isset($_POST['book_now'])) {
    $name = $conn->real_escape_string($_POST['name']);
    $phone = $conn->real_escape_string($_POST['phone']);
    $room = $_POST['room_type'];
    $check_in = $_POST['check_in'];
    $check_out = $_POST['check_out'];
    $amount = $_POST['total_price'];
    $trans_id = $conn->real_escape_string($_POST['transaction_id']);

    $sql = "INSERT INTO online_bookings (customer_name, phone, room_type, check_in, check_out, total_price, transaction_id, status) 
            VALUES ('$name', '$phone', '$room', '$check_in', '$check_out', '$amount', '$trans_id', 'Pending')";

    if ($conn->query($sql)) {
        $message = "<div class='success'>✅ Malipo yamepokelewa! Tutahakiki muamala <b>$trans_id</b> na kukupigia.</div>";
    } else {
        $message = "<div class='error'>❌ Hitilafu: " . $conn->error . "</div>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Online Booking & Payment | Whistling Woods</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body { font-family: sans-serif; background: #f4f7f6; padding: 20px; }
        .card { background: white; max-width: 500px; margin: auto; padding: 30px; border-radius: 15px; box-shadow: 0 5px 20px rgba(0,0,0,0.1); }
        h2 { color: #2d8e47; text-align: center; }
        .price-tag { background: #e8f5e9; padding: 10px; border-radius: 5px; color: #2d8e47; font-weight: bold; text-align: center; margin-bottom: 15px; }
        label { display: block; margin-top: 10px; font-weight: bold; }
        input, select { width: 100%; padding: 12px; margin-top: 5px; border: 1px solid #ddd; border-radius: 8px; box-sizing: border-box; }
        .payment-info { background: #fff3cd; padding: 15px; border-radius: 8px; margin-top: 20px; border: 1px solid #ffeeba; }
        .btn { width: 100%; padding: 15px; background: #2d8e47; color: white; border: none; border-radius: 8px; margin-top: 20px; font-weight: bold; cursor: pointer; }
    </style>
</head>
<body>

<div class="card">
    <h2>Whistling Woods Booking</h2>
    <?php echo $message; ?>

    <form method="POST">
        <label>Jina Kamili:</label>
        <input type="text" name="name" required>

        <label>Namba ya Simu:</label>
        <input type="text" name="phone" required>

        <label>Aina ya Chumba & Bei (kwa siku):</label>
        <select name="room_type" id="room_select" onchange="updatePrice()" required>
            <option value="">-- Chagua Chumba --</option>
            <option value="Single" data-price="35000">Single Room - 35,000/-</option>
            <option value="Double" data-price="50000">Double Room - 50,000/-</option>
            <option value="Deluxe" data-price="85000">Deluxe Suite - 85,000/-</option>
        </select>

        <label>Tarehe za Kukaa:</label>
        <div style="display:flex; gap:10px;">
            <input type="date" name="check_in" required>
            <input type="date" name="check_out" required>
        </div>

        <div class="price-tag" id="total_display">Jumla: 0/-</div>
        <input type="hidden" name="total_price" id="hidden_price">

        <div class="payment-info">
            <strong>💳 JINSI YA KULIPIA:</strong><br>
            Tuma malipo kwenda:<br>
            <b>Lipa Namba (M-Pesa): 556677</b><br>
            Jina: WHISTLING WOODS HOTEL
        </div>

        <label>Namba ya Muamala (Transaction ID):</label>
        <input type="text" name="transaction_id" placeholder="Mfano: RI89SDF34" required>

        <button type="submit" name="book_now" class="btn">THIBITISHA NA KULIPIA</button>
    </form>
</div>

<script>
function updatePrice() {
    var select = document.getElementById("room_select");
    var price = select.options[select.selectedIndex].getAttribute("data-price");
    if(price) {
        document.getElementById("total_display").innerHTML = "Kiasi cha Kulipa: " + Number(price).toLocaleString() + "/-";
        document.getElementById("hidden_price").value = price;
    }
}
</script>

</body>
</html>