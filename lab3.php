<?php
$host = "localhost";
$user = "root"; 
$pass = "";     

$conn = new mysqli($host, $user, $pass);

if ($conn->connect_error) {
    die("З'єднання не вдалося: " . $conn->connect_error);
}

$sql_db = "CREATE DATABASE IF NOT EXISTS my_shop_db";
if ($conn->query($sql_db) === TRUE) {
    echo "База даних готова.<br>";
}

$conn->select_db("my_shop_db");

$sql_table = "CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    quantity INT DEFAULT 0
)";

if ($conn->query($sql_table) === TRUE) {
    echo "Таблиця 'products' успішно створена.<br>";
} else {
    echo "Помилка створення таблиці: " . $conn->error;
}

$conn->query("INSERT INTO products (name, price, quantity) VALUES ('Ноутбук', 25000, 5)");

echo "Дані додано. Перевірте через phpMyAdmin.";

$conn->close();
?>