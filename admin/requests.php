<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';

$stmt = $pdo->query("
    SELECT r.*, c.brand, c.model
    FROM requests r
    JOIN cars c ON r.car_id = c.id
    ORDER BY r.submitted_at DESC
");
$requests = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Заявки</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<h1>Заявки от пользователей</h1>
<p><a href="dashboard.php">← Назад</a></p>

<?php if (!$requests): ?>
    <p>Пока что заявок нет.</p>
<?php else: ?>
    <table border="1" cellpadding="6">
        <tr>
            <th>ID</th>
            <th>Имя</th>
            <th>Контакты</th>
            <th>Авто</th>
            <th>Комментарий</th>
            <th>Дата</th>
        </tr>
        <?php foreach ($requests as $r): ?>
            <tr>
                <td><?= $r['id'] ?></td>
                <td><?= htmlspecialchars($r['name']) ?></td>
                <td>
                    <?= htmlspecialchars($r['phone']) ?><br>
                    <?= htmlspecialchars($r['email']) ?>
                </td>
                <td><?= htmlspecialchars($r['brand']) ?> <?= htmlspecialchars($r['model']) ?></td>
                <td><?= nl2br(htmlspecialchars($r['message'])) ?></td>
                <td><?= $r['submitted_at'] ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
<?php endif; ?>
</body>
</html>
