<?php
include('db.php');

$error = "";
if (isset($_POST['login'])) {
    $user = $conn->real_escape_string($_POST['username']);
    $pass = $_POST['password'];

    // Tunatafuta user mwenye jina na password hiyo hiyo moja kwa moja
    $res = $conn->query("SELECT * FROM users WHERE username = '$user' AND password = '$pass'");
    
    if ($res && $res->num_rows > 0) {
        $row = $res->fetch_assoc();
        $_SESSION['user_id'] = $row['id'];
        $_SESSION['username'] = $row['username'];
        $_SESSION['role'] = $row['role'];
        header("Location: index.php"); // Inatakiwa ikupeleke hapa sasa
        exit();
    } else {
        $error = "❌ Username au Password siyo sahihi!";
    }
}
?>
<body style="background:#2d8e47; font-family:sans-serif; display:flex; justify-content:center; align-items:center; height:100vh;">
    <div style="background:white; padding:40px; border-radius:15px; width:300px; text-align:center;">
        <h2 style="color:#2d8e47;">WHISTLING WOODS</h2>
        <?php if($error) echo "<p style='color:red;'>$error</p>"; ?>
        <form method="POST">
            <input type="text" name="username" placeholder="Username" style="width:100%; padding:10px; margin-bottom:10px;" required>
            <input type="password" name="password" placeholder="Password" style="width:100%; padding:10px; margin-bottom:10px;" required>
            <button type="submit" name="login" style="width:100%; padding:10px; background:#2d8e47; color:white; border:none; border-radius:5px; cursor:pointer;">LOGIN</button>
        </form>
    </div>
</body>