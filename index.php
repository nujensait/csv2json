<?php

/**
 * Точка входа в приложение
 * 
 * Пример использования:
 * php index.php [путь_к_csv_файлу]
 */

// Автозагрузка классов
spl_autoload_register(function ($class) {
    // Преобразуем имя класса в путь к файлу
    $prefix = 'MegaGroup\\';
    $baseDir = __DIR__ . '/src/';
    
    // Если класс не из нашего пространства имен, пропускаем
    if (strpos($class, $prefix) !== 0) {
        return;
    }
    
    // Получаем относительное имя класса
    $relativeClass = substr($class, strlen($prefix));
    
    // Заменяем разделители пространства имен на разделители директорий
    // и добавляем .php в конце
    $file = $baseDir . str_replace('\\', '/', $relativeClass) . '.php';
    
    // Если файл существует, загружаем его
    if (file_exists($file)) {
        require $file;
    }
});

use MegaGroup\CsvReader;
use MegaGroup\TreeBuilder;
use MegaGroup\JsonFormatter;

// Проверяем аргументы командной строки
$csvFile = isset($argv[1]) ? $argv[1] : __DIR__ . '/data/categories.csv';

try {
    // Создаем экземпляр класса для чтения CSV
    $reader = new CsvReader($csvFile);
    
    // Читаем данные из CSV файла
    $data = $reader->read();
    
    // Создаем построитель дерева
    $treeBuilder = new TreeBuilder();
    
    // Строим дерево из данных
    $tree = $treeBuilder->buildTree($data);
    
    // Создаем форматер JSON
    $formatter = new JsonFormatter();
    
    // Форматируем дерево в JSON и выводим
    $json = $formatter->format($tree);
    
    // Выводим результат
    echo $json . PHP_EOL;
    
} catch (\Exception $e) {
    // В случае ошибки выводим сообщение
    echo "Ошибка: " . $e->getMessage() . PHP_EOL;
    exit(1);
}
