<?php
include('db.php');

// 1. Usalama: Hakikisha mhudumu ameingia kwenye mfumo
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// 2. Kushughulikia mabadiliko ya hali (Confirm au Cancel)
if (isset($_GET['action']) && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $status = ($_GET['action'] == 'confirm') ? 'Confirmed' : 'Cancelled';
    
    $update = "UPDATE online_bookings SET status = '$status' WHERE id = '$id'";
    if ($conn->query($update)) {
        header("Location: manage_bookings.php?msg=success");
        exit();
    }
}

// 3. Kuchukua oda zote kutoka kwenye database
$sql = "SELECT * FROM online_bookings ORDER BY id DESC";
$bookings = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="sw">
<head>
    <meta charset="UTF-8">
    <title>Manage Online Bookings | Whistling Woods</title>
    <style>
        :root { --primary: #2d8e47; --dark: #1e1e1e; --light: #f4f7f6; --danger: #d63031; }
        body { font-family: 'Segoe UI', sans-serif; margin: 0; display: flex; background: var(--light); }
        
        /* Sidebar */
        .sidebar { width: 250px; background: var(--dark); height: 100vh; color: white; position: fixed; }
        .sidebar-header { padding: 25px; background: var(--primary); text-align: center; font-weight: bold; font-size: 18px; }
        .menu-item { display: block; padding: 15px 25px; color: #bbb; text-decoration: none; border-left: 4px solid transparent; transition: 0.3s; }
        .menu-item:hover, .active { background: #2a2a2a; color: white; border-left: 4px solid var(--primary); }

        /* Main Content */
        .main-content { margin-left: 250px; flex: 1; padding: 30px; }
        .header-flex { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        
        /* Table Card */
        .card { background: white; padding: 20px; border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,0.05); overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; min-width: 900px; }
        th, td { padding: 15px; text-align: left; border-bottom: 1px solid #eee; }
        th { background: #f8f9fa; color: #666; font-size: 12px; text-transform: uppercase; letter-spacing: 1px; }
        
        /* Status Badges */
        .status { padding: 5px 12px; border-radius: 20px; font-size: 11px; font-weight: bold; text-transform: uppercase; }
        .status-Pending { background: #fff3cd; color: #856404; }
        .status-Confirmed { background: #d4edda; color: #155724; }
        .status-Cancelled { background: #f8d7da; color: #721c24; }
        
        .trans-id { color: #0984e3; font-family: monospace; font-weight: bold; background: #f0f7ff; padding: 2px 5px; border-radius: 4px; }
        
        .btn { padding: 8px 12px; border-radius: 6px; text-decoration: none; font-size: 12px; font-weight: bold; color: white; transition: 0.2s; }
        .btn-confirm { background: var(--primary); margin-right: 5px; }
        .btn-cancel { background: var(--danger); }
        .btn:hover { opacity: 0.8; transform: translateY(-1px); }
    </style>
</head>
<body>

<div class="sidebar">
    <div class="sidebar-header">WHISTLING WOODS</div>
    <a href="index.php" class="menu-item">🏠 Dashibodi</a>
    <a href="manage_bookings.php" class="menu-item active">📩 Online Bookings</a>
    <a href="make_sale.php" class="menu-item">💰 New Sales (POS)</a>
    <a href="add_customer.php" class="menu-item">👤 Register Customer</a>
    <a href="logout.php" class="menu-item" style="color:#ff7675; margin-top: 50px;">🚪 Logout</a>
</div>

<div class="main-content">
    <div class="header-flex">
        <h2 style="color: #333; margin: 0;">📩 Oda za Vyumba (Online)</h2>
        <div style="font-size: 14px; color: #666;">Jumla ya Oda: <b><?php echo $bookings->num_rows; ?></b></div>
    </div>

    <div class="card">
        <table>
            <thead>
                <tr>
                    <th>Mteja</th>
                    <th>Simu</th>
                    <th>Chumba</th>
                    <th>Check In/Out</th><th>Malipo (Tsh)</th>
                    <th>Transaction ID</th>
                    <th>Hali (Status)</th>
                    <th>Vitendo</th>
                </tr>
            </thead>
            <tbody>
                <?php if($bookings && $bookings->num_rows > 0): ?>
                    <?php while($row = $bookings->fetch_assoc()): ?>
                    <tr>
                        <td>
                            <div style="font-weight: bold; color: #333;"><?php echo $row['customer_name']; ?></div>
                            <small style="color: #999; font-size: 10px;"><?php echo $row['created_at']; ?></small>
                        </td>
                        <td><?php echo $row['phone']; ?></td>
                        <td><span style="background: #eee; padding: 3px 7px; border-radius: 4px; font-size: 12px;"><?php echo $row['room_type']; ?></span></td>
                        <td style="font-size: 13px;">
                            <span style="color: green;">In: <?php echo date('d M', strtotime($row['check_in'])); ?></span><br>
                            <span style="color: red;">Out: <?php echo date('d M', strtotime($row['check_out'])); ?></span>
                        </td>
                        <td style="font-weight: bold; color: #2d8e47;">
                            <?php echo number_format($row['total_price']); ?>/-
                        </td>
                        <td><span class="trans-id"><?php echo $row['transaction_id']; ?></span></td>
                        <td>
                            <span class="status status-<?php echo $row['status']; ?>">
                                <?php echo $row['status']; ?>
                            </span>
                        </td>
                        <td>
                            <?php if($row['status'] == 'Pending'): ?>
                                <a href="manage_bookings.php?action=confirm&id=<?php echo $row['id']; ?>" class="btn btn-confirm" onclick="return confirm('Thibitisha malipo na oda hii?')">Thibitisha</a>
                                <a href="manage_bookings.php?action=cancel&id=<?php echo $row['id']; ?>" class="btn btn-cancel" onclick="return confirm('Kataa oda hii?')">Kataa</a>
                            <?php else: ?>
                                <small style="color: #999; font-style: italic;">Imeshughulikiwa</small>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="8" style="text-align: center; padding: 40px; color: #999;">
                            <img src="https://cdn-icons-png.flaticon.com/512/4076/4076432.png" width="50" style="opacity: 0.3; margin-bottom: 10px;"><br>
                            Bado hakuna oda yoyote iliyotumwa.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>