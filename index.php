<?php
// index.php - Главная страница
require_once 'config.php';

$pdo = Database::getConnection();

// Запрос 1: Курсы дороже 5000
$expensiveCourses = $pdo->query("SELECT * FROM courses WHERE price > 5000 ORDER BY price DESC");

// Запрос 2: Курс с самым большим количеством студентов
$mostPopular = $pdo->query("SELECT * FROM courses ORDER BY students_count DESC LIMIT 1")->fetch(PDO::FETCH_ASSOC);

// Все курсы
$courses = $pdo->query("SELECT * FROM courses ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Курсы - Главная</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background: #f0f2f5; padding: 20px; }
        .container { max-width: 1200px; margin: 0 auto; background: white; border-radius: 10px; padding: 25px; }
        h1 { color: #333; margin-bottom: 20px; }
        .btn { display: inline-block; padding: 10px 20px; background: #007bff; color: white; text-decoration: none; border-radius: 5px; margin: 10px 0; }
        .btn:hover { background: #0056b3; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 10px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background: #007bff; color: white; }
        tr:hover { background: #f5f5f5; }
        .queries { background: #e9ecef; padding: 20px; border-radius: 8px; margin-bottom: 25px; }
        .popular-course { background: #d4edda; padding: 15px; border-radius: 8px; margin-top: 10px; }
        .actions a { margin-right: 8px; padding: 5px 10px; text-decoration: none; border-radius: 3px; font-size: 13px; }
        .view { background: #17a2b8; color: white; }
        .edit { background: #ffc107; color: #333; }
        .delete { background: #dc3545; color: white; }
    </style>
</head>
<body>
    <div class="container">
        <h1> Управление курсами</h1>
        
        <a href="create.php" class="btn">➕ Добавить курс</a>
        
        <!-- Результаты запросов -->
        <div class="queries">
            <h3> Результаты запросов к БД:</h3>
            
            <div style="margin-bottom: 15px;">
                <strong> Курсы дороже 5000 руб.:</strong>
                <ul style="margin-left: 25px; margin-top: 8px;">
                    <?php while($course = $expensiveCourses->fetch(PDO::FETCH_ASSOC)): ?>
                        <li><?= htmlspecialchars($course['title']) ?> - 
                            <?= number_format($course['price'], 0, '', ' ') ?> руб. 
                            ( <?= $course['students_count'] ?> студ.)</li>
                    <?php endwhile; ?>
                </ul>
            </div>
            
            <div class="popular-course">
                <strong> Курс с наибольшим количеством студентов:</strong><br>
                <?php if ($mostPopular): ?>
                     Название: <strong><?= htmlspecialchars($mostPopular['title']) ?></strong><br>
                     Преподаватель: <?= htmlspecialchars($mostPopular['teacher']) ?><br>
                     Студентов: <strong><?= $mostPopular['students_count'] ?></strong><br>
                     Цена: <?= number_format($mostPopular['price'], 0, '', ' ') ?> руб.
                <?php endif; ?>
            </div>
        </div>
        
        <h3> Список всех курсов</h3>
        <table>
            <thead>
                <tr><th>ID</th><th>Название</th><th>Преподаватель</th><th>Часов</th><th>Цена</th><th>Студентов</th><th>Действия</th></tr>
            </thead>
            <tbody>
                <?php foreach($courses as $course): ?>
                <tr>
                    <td><?= $course['id'] ?></td>
                    <td><?= htmlspecialchars($course['title']) ?></td>
                    <td><?= htmlspecialchars($course['teacher']) ?></td>
                    <td><?= $course['duration'] ?></td>
                    <td><?= number_format($course['price'], 0, '', ' ') ?></td>
                    <td><?= $course['students_count'] ?></td>
                    <td class="actions">
                        <a href="view.php?id=<?= $course['id'] ?>" class="view">Просмотр</a>
                        <a href="edit.php?id=<?= $course['id'] ?>" class="edit">Редакт.</a>
                        <a href="delete.php?id=<?= $course['id'] ?>" class="delete" onclick="return confirm('Удалить?')">Удалить</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>