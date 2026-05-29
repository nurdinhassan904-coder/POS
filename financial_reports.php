<?php
$conn = new mysqli("localhost", "root", "", "hes_hotel_db");

// 1. Vuta jina kwa usahihi
$b_name = "WHISTLING WOODS HOTEL";
$set_res = $conn->query("SELECT business_name FROM settings WHERE id = 1");
if ($set_res && $row = $set_res->fetch_assoc()) {
    $b_name = $row['business_name'];
}

// 2. Mahesabu (Mauzo & Gharama)
$sales_q = $conn->query("SELECT SUM(total_price) as total FROM sales");
$total_sales = $sales_q->fetch_assoc()['total'] ?? 0;

$exp_q = $conn->query("SELECT SUM(amount) as total FROM expenses");
$total_expenses = $exp_q->fetch_assoc()['total'] ?? 0;

$vat_rate = 0.18;
$total_vat = $total_sales * ($vat_rate / (1 + $vat_rate));
$net_profit = $total_sales - $total_expenses - $total_vat;
?>
<!DOCTYPE html>
<html>
<head>
    <title>Report - <?php echo $b_name; ?></title>
    <style>
        body { font-family: sans-serif; background: #f4f4f4; padding: 20px; }
        .box { max-width: 700px; margin: auto; background: white; padding: 30px; border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); }
        .header { text-align: center; border-bottom: 3px solid #2d8e47; margin-bottom: 20px; padding-bottom: 10px; }
        .row { display: flex; justify-content: space-between; padding: 15px 0; border-bottom: 1px solid #eee; font-size: 18px; }
        .final { background: #2d8e47; color: white; padding: 15px; border-radius: 5px; margin-top: 15px; font-weight: bold; }
    </style>
</head>
<body>
<div class="box">
    <div class="header">
        <h1 style="margin:0;"><?php echo strtoupper($b_name); ?></h1>
        <p>RIPOTI YA KIFEDHA</p>
    </div>
    <div class="row"><span>Mauzo (Sales):</span><span><?php echo number_format($total_sales); ?>/-</span></div>
    <div class="row"><span>Gharama (Expenses):</span><span style="color:red;">- <?php echo number_format($total_expenses); ?>/-</span></div>
    <div class="row"><span>Kadirio la VAT (18%):</span><span>- <?php echo number_format($total_vat); ?>/-</span></div>
    <div class="row final"><span>FAIDA SAFI:</span><span>Tsh <?php echo number_format($net_profit); ?>/-</span></div>
</div>
</body>
</html>