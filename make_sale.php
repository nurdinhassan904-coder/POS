<?php 
error_reporting(0);
include('db.php'); 

if (isset($_POST['complete_sale'])) {
    $p_id = $_POST['product_id'];
    $qty = (int)$_POST['quantity'];
    $service = $_POST['service_type']; 
    $payment = $_POST['payment_method']; 

    $res = $conn->query("SELECT price FROM invertory WHERE id = '$p_id'");
    $item = $res->fetch_assoc();

    if ($item) {
        $total = $item['price'] * $qty;
        $sql = "INSERT INTO sales (product_id, quantity, total_price, service_type, payment_method) 
                VALUES ('$p_id', '$qty', '$total', '$service', '$payment')";
        
        if ($conn->query($sql)) {
            $last_id = $conn->insert_id;
            $conn->query("UPDATE invertory SET stock_quantity = stock_quantity - $qty WHERE id = '$p_id'");
            echo "<script>window.location.href = 'print_receipt.php?id=$last_id';</script>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="sw">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Make Sale - HES POS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #f4f7f6; }
        .navbar { background-color: #2c3e50; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        .card { border: none; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); }
        .btn-primary { background-color: #3498db; border: none; padding: 12px; border-radius: 8px; font-weight: 600; transition: 0.3s; }
        .btn-primary:hover { background-color: #2980b9; transform: translateY(-2px); }
        .form-label { font-weight: 600; color: #555; }
        .form-select, .form-control { border-radius: 8px; padding: 10px; border: 1px solid #dee2e6; }
        .header-title { color: #2c3e50; font-weight: 700; margin-bottom: 25px; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark mb-5">
    <div class="container">
        <a class="navbar-brand" href="#">HES ELECTRICAL POS</a>
        <div class="navbar-nav ms-auto">
            <a class="nav-link" href="invertory.php">Inventory</a>
            <a class="nav-link active" href="make_sale.php">Make Sale</a>
            <a class="nav-link" href="index.php">Dashboard</a>
        </div>
    </div>
</nav>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card p-4">
                <h3 class="header-title text-center">Kamilisha Mauzo</h3>
                
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label">Chagua Bidhaa</label>
                        <select name="product_id" class="form-select" required>
                            <option value="">-- Tafuta bidhaa stoo --</option>
                            <?php
                            $prods = $conn->query("SELECT * FROM invertory WHERE stock_quantity > 0");
                            while($p = $prods->fetch_assoc()) {
                                echo "<option value='".$p['id']."'>".$p['product_name']." (Tsh ".number_format($p['price']).")</option>";
                            }
                            ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Idadi (Quantity)</label>
                        <input type="number" name="quantity" class="form-control" value="1" min="1" required>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Aina ya Huduma</label>
                            <select name="service_type" class="form-select">
                                <option value="Dine-in">Dine-in (Hapa)</option>
                                <option value="Take-away">Take-away</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Njia ya Malipo</label>
                            <select name="payment_method" class="form-select">
                                <option value="Cash">Cash (Taslimu)</option>
                                <option value="M-Pesa">M-Pesa</option>
                                <option value="Tigo-Pesa">Tigo-Pesa</option>
                                <option value="Airtel Money">Airtel Money</option>
                            </select>
                        </div>
                    </div>

                    <div class="mt-4">
                        <button type="submit" name="complete_sale" class="btn btn-primary w-100">
                             SUBMIT & PRINT RECEIPT
                        </button>
                    </div>
                </form>
            </div>
            <p class="text-center mt-4 text-muted" style="font-size: 0.8rem;">Powered by Silab Tech & OCHU Decoration</p>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>