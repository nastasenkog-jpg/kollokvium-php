<?php
// config.php - Общий файл конфигурации и подключения к БД

class Database {
    private static $pdo = null;
    
    public static function getConnection() {
        if (self::$pdo === null) {
            try {
                // Подключение к SQLite
                self::$pdo = new PDO('sqlite:database.sqlite');
                self::$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                
                // АВТОМАТИЧЕСКИ создаем таблицу, если её нет
                self::createTableIfNotExists();
                
            } catch(PDOException $e) {
                die("Ошибка подключения к БД: " . $e->getMessage());
            }
        }
        return self::$pdo;
    }
    
    private static function createTableIfNotExists() {
        // Проверяем, существует ли таблица
        $result = self::$pdo->query("SELECT name FROM sqlite_master WHERE type='table' AND name='courses'");
        
        if (!$result->fetch()) {
            // Создаем таблицу
            $sql = "CREATE TABLE courses (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                title TEXT NOT NULL,
                teacher TEXT NOT NULL,
                duration INTEGER NOT NULL,
                price INTEGER NOT NULL,
                students_count INTEGER NOT NULL
            )";
            self::$pdo->exec($sql);
            
            // Добавляем тестовые данные
            $testData = [
                ['PHP для начинающих', 'Иван Иванов', 40, 3500, 150],
                ['JavaScript Полный курс', 'Мария Петрова', 60, 5500, 280],
                ['Python и анализ данных', 'Алексей Сидоров', 50, 7500, 95],
                ['Веб-дизайн с нуля', 'Елена Смирнова', 45, 4800, 210],
                ['React для профессионалов', 'Дмитрий Козлов', 55, 8500, 45]
            ];
            
            $stmt = self::$pdo->prepare("INSERT INTO courses (title, teacher, duration, price, students_count) VALUES (?, ?, ?, ?, ?)");
            foreach ($testData as $data) {
                $stmt->execute($data);
            }
        }
    }
}
?>