<?php
require_once 'config.php';

$pdo = Database::getConnection();
$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title']);
    $teacher = trim($_POST['teacher']);
    $duration = (int)$_POST['duration'];
    $price = (int)$_POST['price'];
    $students_count = (int)$_POST['students_count'];
    
    if ($title && $teacher && $duration > 0 && $price > 0) {
        $stmt = $pdo->prepare("INSERT INTO courses (title, teacher, duration, price, students_count) VALUES (?, ?, ?, ?, ?)");
        if ($stmt->execute([$title, $teacher, $duration, $price, $students_count])) {
            header('Location: index.php');
            exit;
        }
    }
    $error = 'Заполните все поля';
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Добавить курс</title>
    <style>
        body { font-family: Arial; background: #f0f2f5; padding: 20px; }
        .container { max-width: 500px; margin: 0 auto; background: white; padding: 25px; border-radius: 10px; }
        input { width: 100%; padding: 8px; margin: 5px 0 15px; border: 1px solid #ddd; border-radius: 4px; }
        button { background: #007bff; color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; }
        .error { color: red; }
    </style>
</head>
<body>
    <div class="container">
        <h1>➕ Новый курс</h1>
        <?php if($error): ?><p class="error"><?= $error ?></p><?php endif; ?>
        <form method="POST">
            <label>Название:</label><input type="text" name="title" required>
            <label>Преподаватель:</label><input type="text" name="teacher" required>
            <label>Длительность (часы):</label><input type="number" name="duration" required>
            <label>Цена (руб):</label><input type="number" name="price" required>
            <label>Кол-во студентов:</label><input type="number" name="students_count" required>
            <button type="submit">Сохранить</button>
            <a href="index.php">Отмена</a>
        </form>
    </div>
</body>
</html>