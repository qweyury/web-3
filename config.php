<?php
// config.php - настройки подключения к БД
$servername = "localhost";
$username = "root";
$password = "";
$database = "rosinka_db";

// Создаем соединение
$conn = mysqli_connect($servername, $username, $password, $database);

// Проверяем соединение
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>