<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "hes_hotel_db"; // Jina la database yako

// Fungua mawasiliano na Database
$conn = new mysqli($servername, $username, $password, $dbname);

// Hakikisha mawasiliano yako sawa
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Pokea data kutoka kwenye fomu
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $guest = $_POST['guest_name'];
    $phone = $_POST['phone'];
    $room = $_POST['room_category'];

    // Kodi ya kuingiza data kwenye table ya 'guests'
    $sql = "INSERT INTO guests (fullname, phone, room) VALUES ('$guest', '$phone', '$room')";

    if ($conn->query($sql) === TRUE) {
        echo "<div style='text-align:center; margin-top:50px; font-family:Arial;'>
                <h2 style='color:green;'>Hongera!</h2>
                <p>Taarifa za <b>$guest</b> zimehifadhiwa vizuri kwenye mfumo wa HES Hotel.</p>
                <a href='index.html'>Rudi Nyuma</a>
              </div>";
    } else {
        echo "Kuna tatizo: " . $conn->error;
    }
}

$conn->close();
?>