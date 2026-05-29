<?php
// 1. ANZA SESSION NA DATABASE JUU KABISA
session_start();
include('db.php');

// 2. ULINZI: Kama hajalogin, arudi Login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// 3. DATA ZA TAKWIMU (Hapa tunachukua data za kadi)
$leo = date('Y-m-d');
$mauzo_leo = $conn->query("SELECT SUM(total_price) as jumla FROM sales WHERE DATE(sale_date) = '$leo'")->fetch_assoc();
$oda_mpya = $conn->query("SELECT COUNT(*) as jumla FROM online_bookings WHERE status = 'Pending'")->fetch_assoc();
$wateja = $conn->query("SELECT COUNT(*) as jumla FROM customers")->fetch_assoc();

// 4. DATA YA GRAFU (Siku 7)
$siku = []; $mapato = [];
for ($i = 6; $i >= 0; $i--) {
    $date = date('Y-m-d', strtotime("-$i days"));
    $siku[] = date('D', strtotime($date));
    $res = $conn->query("SELECT SUM(total_price) as jumla FROM sales WHERE DATE(sale_date) = '$date'")->fetch_assoc();
    $mapato[] = $res['jumla'] ?? 0;
}
?>

<!DOCTYPE html>
<html lang="sw">
<head>
    <meta charset="UTF-8">
    <title>Whistling Woods | Smart Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        :root { --primary: #2ecc71; --dark: #131c2d; --bg: #f0f2f5; }
        body { font-family: 'Poppins', sans-serif; margin: 0; display: flex; background: var(--bg); }
        
        /* SIDEBAR STYLE */
        .sidebar { width: 260px; background: var(--dark); height: 100vh; color: white; position: fixed; }
        .sidebar-header { padding: 25px; background: #27ae60; text-align: center; font-weight: bold; font-size: 18px; }
        .nav-menu { padding: 15px 0; }
        .nav-link { display: flex; align-items: center; padding: 12px 25px; color: #8a94a6; text-decoration: none; transition: 0.3s; font-size: 14px; }
        .nav-link i { margin-right: 15px; width: 20px; text-align: center; }
        .nav-link:hover, .nav-link.active { color: white; background: rgba(255,255,255,0.05); border-left: 4px solid var(--primary); }

        /* MAIN CONTENT STYLE */
        .main { margin-left: 260px; flex: 1; padding: 30px; width: calc(100% - 260px); }
        .top-nav { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; background: white; padding: 15px 25px; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        
        .grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 20px; }
        .stat-card { background: white; padding: 20px; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); display: flex; align-items: center; }
        .icon-box { width: 50px; height: 50px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 20px; margin-right: 15px; }
        .c-green { background: #e8f5e9; color: #2ecc71; }
        .c-orange { background: #fff3e0; color: #f39c12; }
        .c-blue { background: #e3f2fd; color: #3498db; }

        .analytics { background: white; padding: 25px; border-radius: 20px; margin-top: 30px; box-shadow: 0 5px 20px rgba(0,0,0,0.05); }
    </style>
</head>
<body>

    <div class="sidebar">
        <div class="sidebar-header">WHISTLING WOODS</div>
        <div class="nav-menu">
            <a href="index.php" class="nav-link active"><i class="fas fa-desktop"></i> Dashboard</a>
            <a href="make_sale.php" class="nav-link"><i class="fas fa-shopping-cart"></i> Mauzo Mapya</a>
            <a href="manage_bookings.php" class="nav-link"><i class="fas fa-hotel"></i> Bookings</a>
            <a href="room_status.php" class="nav-link"><i class="fas fa-door-open"></i> Room Status</a>
            <a href="customer_list.php" class="nav-link"><i class="fas fa-users"></i> Wateja</a>
            <a href="inventory.php" class="nav-link"><i class="fas fa-boxes"></i> Stoo (Inventory)</a>
            <a href="financial_report.php" class="nav-link"><i class="fas fa-file-invoice-dollar"></i> Financial Report</a>

            <?php if(isset($_SESSION['role']) && $_SESSION['role'] == 'Admin'): ?>
                <hr style="border: 0.5px solid rgba(255,255,255,0.1); margin: 10px 20px;">
                <a href="all_reports.php" class="nav-link"><i class="fas fa-chart-bar"></i> Ripoti Kuu</a>
                <a href="user_management.php" class="nav-link"><i class="fas fa-user-shield"></i> Watumiaji</a>
                <a href="settings.php" class="nav-link"><i class="fas fa-cog"></i> Mipangilio</a>
            <?php endif; ?>

            <a href="logout.php" class="nav-link" style="margin-top:30px; color:#ff7675;"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
    </div>

    <div class="main">
        <div class="top-nav">
            <div>
                <h2 style="margin:0;">Dashboard</h2>
                <small style="color:#888;">Karibu, <b><?php echo $_SESSION['username']; ?></b> (<?php echo $_SESSION['role']; ?>)</small>
            </div>
            <div id="clock" style="font-weight:bold; color:var(--primary);"></div>
        </div>

        <div class="grid">
            <div class="stat-card">
                <div class="icon-box c-green"><i class="fas fa-money-bill-wave"></i></div>
                <div><h3 style="margin:0;"><?php echo number_format($mauzo_leo['jumla'] ?? 0); ?>/-</h3><p style="margin:0; font-size:12px; color:#999;">Mauzo ya Leo</p></div>
            </div>
            <div class="stat-card">
                <div class="icon-box c-orange"><i class="fas fa-bell"></i></div>
                <div><h3 style="margin:0;"><?php echo $oda_mpya['jumla']; ?></h3><p style="margin:0; font-size:12px; color:#999;">Oda Mpya</p></div>
            </div>
            <div class="stat-card">
                <div class="icon-box c-blue"><i class="fas fa-users"></i></div>
                <div><h3 style="margin:0;"><?php echo $wateja['jumla']; ?></h3><p style="margin:0; font-size:12px; color:#999;">Wateja</p></div>
            </div>
        </div>

        <div class="analytics">
            <h3 style="margin-top:0;">Mwenendo wa Mauzo (Wiki Hii)</h3>
            <canvas id="salesChart" height="100"></canvas>
        </div>
    </div>

    <script>
        // SAA YA LIVE
        setInterval(() => {
            const now = new Date();
            document.getElementById('clock').innerText = now.toLocaleTimeString();
        }, 1000);

        // GRAFU YA CHART.JS
        const ctx = document.getElementById('salesChart').getContext('2d');
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: <?php echo json_encode($siku); ?>,
                datasets: [{
                    label: 'Mapato (Tsh)',
                    data: <?php echo json_encode($mapato); ?>,
                    borderColor: '#2ecc71',
                    borderWidth: 3,
                    tension: 0.4,
                    fill: true,
                    backgroundColor: 'rgba(46, 204, 113, 0.1)'
                }]
            },
            options: {
                responsive: true,
                plugins: { legend: { display: false } },
                scales: { y: { beginAtZero: true } }
            }
        });
    </script>
</body>
</html>