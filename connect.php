<?php
$servername = "localhost";
$username = "root";
$password = "";
$database = "scout_app"; //users
$conn = new mysqli($servername, $username, $password, $database);

if ($conn->connect_error) {
    die("فشل الاتصال بقاعدة البيانات: " . $conn->connect_error);
} else {
    echo "✅ تم الاتصال بقاعدة البيانات بنجاح!";
}
?>
