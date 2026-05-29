<?php
$conn = new mysqli("localhost", "root", "", "hes_hotel_db");
if ($conn->connect_error) { die("Database Connection Failed"); }

// --- 1. KODI YA KUFUTA MAUZO (DELETE) ---
if (isset($_GET['delete_id'])) {
    $id_to_delete = $_GET['delete_id'];
    
    // Tunafuta mauzo kulingana na ID yake
    $del_sql = "DELETE FROM sales WHERE id = '$id_to_delete'";
    if ($conn->query($del_sql)) {
        header("Location: sales_report.php?msg=deleted");
        exit();
    }
}

// Pata mauzo yote
$sql = "SELECT sales.*, products.product_name 
        FROM sales 
        JOIN products ON sales.product_id = products.id 
        ORDER BY sales.sale_date DESC";
$result = $conn->query($sql);

$total_query = $conn->query("SELECT SUM(total_price) as grand_total FROM sales");
$total_row = $total_query->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="sw">
<head>
    <meta charset="UTF-8">
    <title>Sales Report - HES POS</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f4f7f6; padding: 20px; }
        .container { max-width: 1000px; margin: auto; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; border-bottom: 2px solid #007bff; padding-bottom: 10px; }
        .btn-blue { background: #007bff; color: white; text-decoration: none; padding: 10px 15px; border-radius: 5px; font-weight: bold; }
        
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 12px; border: 1px solid #eee; text-align: left; }
        th { background: #f8f9fa; }
        
        /* Rangi ya kitufe cha kufuta */
        .btn-delete { 
            color: #d93025; 
            text-decoration: none; 
            font-weight: bold; 
            background: #fce8e6; 
            padding: 5px 10px; 
            border-radius: 4px; 
            font-size: 12px;
        }
        .btn-delete:hover { background: #d93025; color: white; }
    </style>
</head>
<body>

<div class="container">
    <div class="header">
        <h2>Mauzo Yote</h2>
        <a href="make_sale.php" class="btn-blue">← RUDI KUUZA</a>
    </div>

    <?php if(isset($_GET['msg'])) echo "<p style='color:red; font-weight:bold;'>Mauzo yamefutwa!</p>"; ?>

    <table>
        <thead>
            <tr>
                <th>Tarehe</th>
                <th>Bidhaa</th>
                <th>Qty</th>
                <th>Malipo</th>
                <th>Jumla (Tsh)</th>
                <th>Action</th> </tr>
        </thead>
        <tbody>
            <?php while($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?php echo $row['sale_date']; ?></td>
                <td><?php echo $row['product_name']; ?></td>
                <td><?php echo $row['quantity']; ?></td>
                <td><?php echo $row['payment_method']; ?></td>
                <td><?php echo number_format($row['total_price']); ?></td>
                <td>
                    <a href="sales_report.php?delete_id=<?php echo $row['id']; ?>" 
                       class="btn-delete" 
                       onclick="return confirm('Je, una uhakika unataka kufuta mauzo haya?')">
                       FUTA
                    </a>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
        <tfoot>
            <tr style="font-weight:bold; background:#e8f0fe;">
                <td colspan="4" align="right">JUMLA KUU:</td>
                <td colspan="2">Tsh <?php echo number_format($total_row['grand_total'] ?? 0); ?></td>
            </tr>
        </tfoot>
    </table>
</div>

</body>
</html>