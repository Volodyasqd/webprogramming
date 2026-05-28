<?php
require_once 'db.php';

$stmt = $pdo->query("SELECT * FROM vehicles ORDER BY created_at DESC");
$vehicles = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Моя Сервісна Книжка</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f4f9; padding: 20px; }
        .container { max-width: 800px; margin: auto; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        h1, h2 { color: #333; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 10px; border: 1px solid #ddd; text-align: left; }
        th { background: #007bff; color: white; }
        .form-group { margin-bottom: 15px; }
        input { padding: 8px; width: 90%; }
        button { padding: 10px 15px; background: #28a745; color: white; border: none; cursor: pointer; border-radius: 4px; }
        button:hover { background: #218838; }
    </style>
</head>
<body>

<div class="container">
    <h1> Сервісна книжка авто</h1>
    
    <h2>Додати новий автомобіль</h2>
    <form action="add_vehicle.php" method="POST">
        <div class="form-group">
            <label>Марка (наприклад, Skoda):</label><br>
            <input type="text" name="brand" required>
        </div>
        <div class="form-group">
            <label>Модель (наприклад, Octavia):</label><br>
            <input type="text" name="model" required>
        </div>
        <div class="form-group">
            <label>Рік випуску:</label><br>
            <input type="number" name="year" min="1900" max="2026" required>
        </div>
        <div class="form-group">
            <label>VIN-код (необов'язково):</label><br>
            <input type="text" name="vin_code">
        </div>
        <button type="submit">Додати авто</button>
    </form>

    <h2>Мій гараж</h2>
    <table>
        <tr>
            <th>ID</th>
            <th>Марка</th>
            <th>Модель</th>
            <th>Рік</th>
            <th>VIN-код</th>
        </tr>
        <?php foreach ($vehicles as $car): ?>
        <tr>
            <td><?= $car['id'] ?></td>
            <td><?= htmlspecialchars($car['brand']) ?></td>
            <td><?= htmlspecialchars($car['model']) ?></td>
            <td><?= $car['year'] ?></td>
            <td><?= htmlspecialchars($car['vin_code']) ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
</div>

</body>
</html>