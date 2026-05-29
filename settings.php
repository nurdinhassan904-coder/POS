<?php
session_start();
include('db.php');

// 1. Usalama: Hakikisha Admin tu ndiye anaingia hapa
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'Admin') {
    header("Location: index.php");
    exit();
}

$message = "";

// 2. Kushughulikia Update ya Password
if (isset($_POST['update_pass'])) {
    $new_pass = $_POST['new_password'];
    $user_id = $_SESSION['user_id'];
    
    $sql = "UPDATE users SET password = '$new_pass' WHERE id = '$user_id'";
    if ($conn->query($sql)) {
        $message = "<div class='success'>✅ Password imebadilishwa kikamilifu!</div>";
    }
}

// 3. Kushughulikia Update ya Taarifa za Hoteli (Mfano: Malipo)
// Hapa unaweza kuongeza table ya 'settings' kwenye database yako baadaye
?>

<!DOCTYPE html>
<html lang="sw">
<head>
    <meta charset="UTF-8">
    <title>Mipangilio | Whistling Woods</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root { --primary: #2ecc71; --dark: #131c2d; --bg: #f0f2f5; }
        body { font-family: 'Poppins', sans-serif; margin: 0; display: flex; background: var(--bg); }
        
        /* Sidebar */
        .sidebar { width: 260px; background: var(--dark); height: 100vh; color: white; position: fixed; }
        .sidebar-brand { padding: 30px; background: #27ae60; text-align: center; font-weight: bold; }
        .nav-link { display: flex; align-items: center; padding: 15px 25px; color: #8a94a6; text-decoration: none; transition: 0.3s; }
        .nav-link:hover, .active { color: white; background: rgba(255,255,255,0.05); border-right: 4px solid var(--primary); }
        .nav-link i { margin-right: 15px; }

        .main { margin-left: 260px; flex: 1; padding: 40px; }
        .card { background: white; padding: 30px; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); max-width: 600px; }
        
        .form-group { margin-bottom: 20px; }
        label { display: block; margin-bottom: 8px; font-weight: bold; color: #555; }
        input { width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 10px; box-sizing: border-box; }
        
        .btn-save { background: var(--primary); color: white; border: none; padding: 15px 30px; border-radius: 10px; font-weight: bold; cursor: pointer; width: 100%; transition: 0.3s; }
        .btn-save:hover { background: #27ae60; transform: translateY(-2px); }
        
        .success { background: #d4edda; color: #155724; padding: 15px; border-radius: 10px; margin-bottom: 20px; }
    </style>
</head>
<body>

    <div class="sidebar">
        <div class="sidebar-brand">WHISTLING WOODS</div>
        <div style="padding-top:20px;">
            <a href="index.php" class="nav-link"><i class="fas fa-th-large"></i> Dashboard</a>
            <a href="make_sale.php" class="nav-link"><i class="fas fa-cash-register"></i> New Sales</a>
            <a href="manage_bookings.php" class="nav-link"><i class="fas fa-bed"></i> Bookings</a>
            <a href="settings.php" class="nav-link active"><i class="fas fa-cog"></i> Mipangilio</a>
            <a href="logout.php" class="nav-link" style="margin-top:50px; color:#ff7675;"><i class="fas fa-power-off"></i> Logout</a>
        </div>
    </div>

    <div class="main">
        <h1>⚙️ Mipangilio ya Mfumo</h1>
        <p style="color: #888;">Badilisha password na taarifa za kibiashara hapa.</p>

        <?php echo $message; ?>

        <div class="card">
            <h3>Badilisha Password</h3>
            <form method="POST">
                <div class="form-group">
                    <label>Username (Haikubaliki kubadilishwa):</label>
                    <input type="text" value="<?php echo $_SESSION['username']; ?>" disabled style="background: #f9f9f9;">
                </div>
                <div class="form-group">
                    <label>Password Mpya:</label>
                    <input type="password" name="new_password" placeholder="Ingiza password mpya" required>
                </div>
                <button type="submit" name="update_pass" class="btn-save">HIFADHIMABADILIKO</button>
            </form>

            <hr style="margin: 40px 0; border: 0; border-top: 1px solid #eee;">

            <h3>Taarifa za Malipo (Lipa Namba)</h3>
            <div class="form-group">
                <label>Namba ya M-Pesa / Lipa Namba:</label>
                <input type="text" value="556677" placeholder="Mfano: 556677">
                <small style="color: #999;">Hii itaonekana kwenye fomu ya wateja wanapoweka booking.</small>
            </div>
            <button class="btn-save" style="background: #3498db;">UPDATE MALIPO</button>
        </div>
    </div>

</body>
</html>