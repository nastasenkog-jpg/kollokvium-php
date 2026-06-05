<?php
// init_db.php - Исправленная версия

try {
    // Получаем путь к папке
    $dbPath = __DIR__ . '/database.sqlite';
    
    echo "Путь к БД: " . $dbPath . "<br><br>";
    
    // Подключаемся к SQLite
    $pdo = new PDO('sqlite:' . $dbPath);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Проверяем существование таблицы
    $tableExists = $pdo->query("SELECT name FROM sqlite_master WHERE type='table' AND name='courses'")->fetch();
    
    if (!$tableExists) {
        echo "Таблица не найдена. Создаем...<br>";
        
        // Создаем таблицу
        $sql = "CREATE TABLE courses (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            title TEXT NOT NULL,
            teacher TEXT NOT NULL,
            duration INTEGER NOT NULL,
            price INTEGER NOT NULL,
            students_count INTEGER NOT NULL
        )";
        
        $pdo->exec($sql);
        echo " Таблица создана<br>";
        
        // Добавляем данные
        $testData = [
            ['PHP для начинающих', 'Иван Иванов', 40, 3500, 150],
            ['JavaScript Полный курс', 'Мария Петрова', 60, 5500, 280],
            ['Python и анализ данных', 'Алексей Сидоров', 50, 7500, 95],
            ['Веб-дизайн с нуля', 'Елена Смирнова', 45, 4800, 210],
            ['React для профессионалов', 'Дмитрий Козлов', 55, 8500, 45]
        ];
        
        $insert = $pdo->prepare("INSERT INTO courses (title, teacher, duration, price, students_count) VALUES (?, ?, ?, ?, ?)");
        
        foreach ($testData as $data) {
            $insert->execute($data);
        }
        
        echo " Добавлено " . count($testData) . " курсов<br>";
        
    } else {
        echo "Таблица уже существует.<br>";
        
        // Проверяем, есть ли данные
        $count = $pdo->query("SELECT COUNT(*) FROM courses")->fetchColumn();
        echo "Найдено записей: " . $count . "<br>";
        
        if ($count == 0) {
            echo "Добавляем тестовые данные...<br>";
            $testData = [
                ['PHP для начинающих', 'Иван Иванов', 40, 3500, 150],
                ['JavaScript Полный курс', 'Мария Петрова', 60, 5500, 280],
                ['Python и анализ данных', 'Алексей Сидоров', 50, 7500, 95],
                ['Веб-дизайн с нуля', 'Елена Смирнова', 45, 4800, 210],
                ['React для профессионалов', 'Дмитрий Козлов', 55, 8500, 45]
            ];
            
            $insert = $pdo->prepare("INSERT INTO courses (title, teacher, duration, price, students_count) VALUES (?, ?, ?, ?, ?)");
            
            foreach ($testData as $data) {
                $insert->execute($data);
            }
            echo " Данные добавлены<br>";
        }
    }
    
    // Показываем содержимое таблицы для проверки
    $courses = $pdo->query("SELECT * FROM courses");
    echo "<hr>";
    echo "<h3>Содержимое таблицы:</h3>";
    echo "<table border='1' cellpadding='5'>";
    echo "<tr><th>ID</th><th>Название</th><th>Преподаватель</th><th>Цена</th><th>Студентов</th></tr>";
    foreach($courses as $course) {
        echo "<tr>";
        echo "<td>" . $course['id'] . "</td>";
        echo "<td>" . $course['title'] . "</td>";
        echo "<td>" . $course['teacher'] . "</td>";
        echo "<td>" . $course['price'] . "</td>";
        echo "<td>" . $course['students_count'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
    
    echo "<hr>";
    echo "<a href='index.php' style='font-size:18px;'>🔗 Перейти к index.php</a>";
    
} catch(PDOException $e) {
    echo " ОШИБКА: " . $e->getMessage();
    echo "<br><br>";
    echo " Текущая директория: " . __DIR__;
    echo "<br> Права на запись: " . (is_writable(__DIR__) ? "Есть" : "Нет");
}
?>