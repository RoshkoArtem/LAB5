<?php
// db.php — підключення до бази даних MySQL

$host = "localhost";
$user = "root";          // стандартний логін XAMPP
$pass = "";              // у XAMPP пароль порожній
$db   = "lab5_softalco"; // назва БД, яку ми створили в phpMyAdmin

// Створюємо підключення
$cn = mysqli_connect($host, $user, $pass, $db);

// Перевірка на помилку
if (!$cn) {
    die("Помилка підключення до MySQL: " . mysqli_connect_error());
}

// Встановлюємо кодування UTF-8 (щоб коректно показувався український текст)
mysqli_set_charset($cn, "utf8mb4");
