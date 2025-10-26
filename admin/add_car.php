<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';

$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $brand = trim(isset($_POST['brand']) ? $_POST['brand'] : '');
    $model = trim(isset($_POST['model']) ? $_POST['model'] : '');
    $year = intval(isset($_POST['year']) ? $_POST['year'] : 0);
    $price = floatval(isset($_POST['price']) ? $_POST['price'] : 0);
    $mileage = intval(isset($_POST['mileage']) ? $_POST['mileage'] : 0);
    $fuel = trim(isset($_POST['fuel_type']) ? $_POST['fuel_type'] : '');
    $transmission = trim(isset($_POST['transmission']) ? $_POST['transmission'] : '');
    $description = trim(isset($_POST['description']) ? $_POST['description'] : '');
    $image_path = trim(isset($_POST['image_path']) ? $_POST['image_path'] : '');

    if ($brand && $model && $year && $price > 0) {
        $stmt = $pdo->prepare("INSERT INTO cars 
            (brand, model, year, price, mileage, fuel_type, transmission, description, image_path)
            VALUES 
            (:brand, :model, :year, :price, :mileage, :fuel, :trans, :descr, :img)");

        $stmt->execute([
            'brand' => $brand,
            'model' => $model,
            'year' => $year,
            'price' => $price,
            'mileage' => $mileage,
            'fuel' => $fuel,
            'trans' => $transmission,
            'descr' => $description,
            'img' => $image_path
        ]);

        $success = true;
    }
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Добавить авто</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<h1>Добавить автомобиль</h1>

<?php if ($success): ?>
    <p class="success">Автомобиль успешно добавлен!</p>
<?php endif; ?>

<form method="post" class="request-form">
    <input type="text" name="brand" placeholder="Марка" required>
    <input type="text" name="model" placeholder="Модель" required>
    <input type="number" name="year" placeholder="Год выпуска" required>
    <input type="number" name="price" placeholder="Цена" required>
    <input type="number" name="mileage" placeholder="Пробег">
    <input type="text" name="fuel_type" placeholder="Тип топлива">
    <input type="text" name="transmission" placeholder="КПП">
    <textarea name="description" placeholder="Описание" rows="4"></textarea>
    <input type="text" name="image_path" placeholder="Путь к фото (например: assets/bmw.jpg)">
    <button type="submit">Добавить</button>
</form>

<p><a href="dashboard.php">← Назад</a></p>
</body>
</html>
