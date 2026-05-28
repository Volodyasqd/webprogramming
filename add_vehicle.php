<?php
require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $brand = $_POST['brand'];
    $model = $_POST['model'];
    $year = $_POST['year'];
    
    $vin_code = !empty($_POST['vin_code']) ? $_POST['vin_code'] : null;

    $user_id = 1;

    try {
        $sql = "INSERT INTO vehicles (user_id, brand, model, year, vin_code) VALUES (?, ?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$user_id, $brand, $model, $year, $vin_code]);

        header("Location: indexx.php");
        exit();
        
    } catch (PDOException $e) {
        die("Помилка при додаванні авто в базу: " . $e->getMessage());
    }
}
?>