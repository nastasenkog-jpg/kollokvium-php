<?php
require_once 'config.php';
$pdo = Database::getConnection();

$id = (int)$_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM courses WHERE id = ?");
$stmt->execute([$id]);
$course = $stmt->fetch();

if (!$course) {
    header('Location: index.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Просмотр курса</title>
    <style>
        body { font-family: Arial; background: #f0f2f5; padding: 20px; }
        .container { max-width: 600px; margin: 0 auto; background: white; padding: 25px; border-radius: 10px; }
        .info { background: #f8f9fa; padding: 20px; border-radius: 8px; }
        .btn { display: inline-block; padding: 8px 15px; margin-top: 20px; background: #007bff; color: white; text-decoration: none; border-radius: 4px; }
    </style>
</head>
<body>
    <div class="container">
        <h1>📘 Информация о курсе</h1>
        <div class="info">
            <p><strong>ID:</strong> <?= $course['id'] ?></p>
            <p><strong>Название:</strong> <?= htmlspecialchars($course['title']) ?></p>
            <p><strong>Преподаватель:</strong> <?= htmlspecialchars($course['teacher']) ?></p>
            <p><strong>Длительность:</strong> <?= $course['duration'] ?> часов</p>
            <p><strong>Цена:</strong> <?= number_format($course['price'], 0, '', ' ') ?> руб.</p>
            <p><strong>Студентов:</strong> <?= $course['students_count'] ?></p>
        </div>
        <a href="edit.php?id=<?= $course['id'] ?>" class="btn" style="background:#ffc107; color:#333;">✏️ Редактировать</a>
        <a href="index.php" class="btn">← Назад</a>
    </div>
</body>
</html>