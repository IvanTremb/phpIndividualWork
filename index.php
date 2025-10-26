<?php
require_once __DIR__ . '/includes/db.php';

// Получаем параметры поиска
$model = isset($_GET['model']) ? $_GET['model'] : '';
$year = isset($_GET['year']) ? $_GET['year'] : '';
$max_price = isset($_GET['max_price']) ? $_GET['max_price'] : '';

// Подготавливаем SQL с фильтрами
$sql = "SELECT * FROM cars WHERE 1=1";
$params = [];

if ($model !== '') {
    $sql .= " AND model ILIKE :model";
    $params['model'] = "%$model%";
}

if ($year !== '') {
    $sql .= " AND year = :year";
    $params['year'] = $year;
}

if ($max_price !== '') {
    $sql .= " AND price <= :max_price";
    $params['max_price'] = $max_price;
}

$sql .= " ORDER BY created_at DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$cars = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>AutoMarket – Продажа автомобилей</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<h1>AutoMarket – Каталог автомобилей</h1>

<form method="get" class="search-form">
    <input type="text" name="model" placeholder="Модель" value="<?= htmlspecialchars($model) ?>">
    <input type="number" name="year" placeholder="Год выпуска" value="<?= htmlspecialchars($year) ?>">
    <input type="number" name="max_price" placeholder="Макс. цена" value="<?= htmlspecialchars($max_price) ?>">
    <button type="submit">Поиск</button>
</form>

<?php if (count($cars) === 0): ?>
    <p>Ничего не найдено.</p>
<?php else: ?>
    <div class="car-list">
        <?php foreach ($cars as $car): ?>
            <div class="car-item">
                <?php if (!empty($car['image_path'])): ?>
                    <img src="<?= htmlspecialchars($car['image_path']) ?>" alt="Фото автомобиля">
                <?php endif; ?>
                <h2><?= htmlspecialchars($car['brand']) . ' ' . htmlspecialchars($car['model']) ?></h2>
                <p>Год: <?= $car['year'] ?></p>
                <p>Цена: <?= $car['price'] ?> ₽</p>
                <a href="car.php?id=<?= $car['id'] ?>">Подробнее</a>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
</body>
</html>