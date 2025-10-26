<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';

// Получаем список авто
$stmt = $pdo->query("SELECT * FROM cars ORDER BY created_at DESC");
$cars = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Панель администратора</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<h1>Панель администратора</h1>

<p><a href="add_car.php">➕ Добавить автомобиль</a></p>
<p><a href="requests.php">📥 Заявки от пользователей</a></p>
<p><a href="../index.php">← На главную</a></p>

<h2>Список автомобилей</h2>

<?php if (count($cars) === 0): ?>
    <p>Нет ни одного автомобиля.</p>
<?php else: ?>
    <table border="1" cellpadding="5">
        <tr>
            <th>ID</th>
            <th>Марка</th>
            <th>Модель</th>
            <th>Год</th>
            <th>Цена</th>
            <th>Управление</th>
        </tr>
        <?php foreach ($cars as $car): ?>
            <tr>
                <td><?= $car['id'] ?></td>
                <td><?= htmlspecialchars($car['brand']) ?></td>
                <td><?= htmlspecialchars($car['model']) ?></td>
                <td><?= $car['year'] ?></td>
                <td><?= $car['price'] ?> ₽</td>
                <td>
                    <a href="edit_car.php?id=<?= $car['id'] ?>">✏️</a>
                    <a href="delete_car.php?id=<?= $car['id'] ?>" onclick="return confirm('Удалить авто?')">🗑️</a>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
<?php endif; ?>
</body>
</html>
