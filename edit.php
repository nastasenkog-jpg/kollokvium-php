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

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare("UPDATE courses SET title=?, teacher=?, duration=?, price=?, students_count=? WHERE id=?");
    $stmt->execute([
        $_POST['title'], $_POST['teacher'], (int)$_POST['duration'],
        (int)$_POST['price'], (int)$_POST['students_count'], $id
    ]);
    header('Location: view.php?id=' . $id);
    exit;
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Редактировать курс</title>
    <style>
        body { font-family: Arial; background: #f0f2f5; padding: 20px; }
        .container { max-width: 500px; margin: 0 auto; background: white; padding: 25px; border-radius: 10px; }
        input { width: 100%; padding: 8px; margin: 5px 0 15px; border: 1px solid #ddd; border-radius: 4px; }
        button { background: #ffc107; color: #333; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; }
    </style>
</head>
<body>
    <div class="container">
        <h1>✏️ Редактирование</h1>
        <form method="POST">
            <label>Название:</label><input type="text" name="title" value="<?= htmlspecialchars($course['title']) ?>" required>
            <label>Преподаватель:</label><input type="text" name="teacher" value="<?= htmlspecialchars($course['teacher']) ?>" required>
            <label>Длительность (часы):</label><input type="number" name="duration" value="<?= $course['duration'] ?>" required>
            <label>Цена (руб):</label><input type="number" name="price" value="<?= $course['price'] ?>" required>
            <label>Кол-во студентов:</label><input type="number" name="students_count" value="<?= $course['students_count'] ?>" required>
            <button type="submit">Сохранить</button>
            <a href="view.php?id=<?= $id ?>">Отмена</a>
        </form>
    </div>
</body>
</html>