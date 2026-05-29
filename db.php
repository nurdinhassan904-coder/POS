<?php
// Hii inahakikisha session inaanza mara moja tu bila kuleta kosa
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Unganisha na database - hakikisha jina la db ni hes_hotel_db kama inavyoonekana kwenye picha yako
$conn = mysqli_connect("localhost", "root", "", "hes_hotel_db");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>