<?php
require_once __DIR__ . '/includes/db.php';

$id = isset($_GET['id']) ? $_GET['id'] : null;

if (!$id || !is_numeric($id)) {
    die("Некорректный ID автомобиля");
}

// Получаем авто
$stmt = $pdo->prepare("SELECT * FROM cars WHERE id = :id");
$stmt->execute(['id' => $id]);
$car = $stmt->fetch();

if (!$car) {
    die("Автомобиль не найден");
}

// Обработка формы
$success = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim(isset($_POST['name']) ? $_POST['name'] : '');
    $email = trim(isset($_POST['email']) ? $_POST['email'] : '');
    $phone = trim(isset($_POST['phone']) ? $_POST['phone'] : '');
    $message = trim(isset($_POST['message']) ? $_POST['message'] : '');

    if ($name && ($email || $phone)) {
        $stmt = $pdo->prepare("
            INSERT INTO requests (name, phone, email, message, car_id) 
            VALUES (:name, :phone, :email, :message, :car_id)
        ");
        $stmt->execute([
            'name' => $name,
            'phone' => $phone,
            'email' => $email,
            'message' => $message,
            'car_id' => $car['id']
        ]);
        $success = true;
    }
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($car['brand']) ?> <?= htmlspecialchars($car['model']) ?></title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<h1><?= htmlspecialchars($car['brand']) ?> <?= htmlspecialchars($car['model']) ?></h1>

<?php if (!empty($car['image_path'])): ?>
    <img src="<?= htmlspecialchars($car['image_path']) ?>" alt="Фото" style="max-width: 400px">
<?php endif; ?>

<ul>
    <li>Год выпуска: <?= $car['year'] ?></li>
    <li>Цена: <?= $car['price'] ?> ₽</li>
    <li>Пробег: <?= $car['mileage'] ?> км</li>
    <li>Тип топлива: <?= $car['fuel_type'] ?></li>
    <li>КПП: <?= $car['transmission'] ?></li>
</ul>

<p><?= nl2br(htmlspecialchars($car['description'])) ?></p>

<hr>

<h2>Оставить заявку</h2>

<?php if ($success): ?>
    <p class="success">Спасибо! Ваша заявка принята.</p>
<?php else: ?>
    <form method="post" class="request-form">
        <input type="text" name="name" placeholder="Ваше имя" required>
        <input type="email" name="email" placeholder="Email">
        <input type="text" name="phone" placeholder="Телефон">
        <textarea name="message" placeholder="Комментарий или вопрос" rows="4"></textarea>
        <button type="submit">Отправить заявку</button>
    </form>
<?php endif; ?>

<p><a href="index.php">← Назад к каталогу</a></p>
</body>
</html>