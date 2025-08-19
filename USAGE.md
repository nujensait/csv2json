# Руководство по использованию

## Описание решения

Данное решение реализует конвертацию CSV-файла с древовидной структурой в JSON-формат без использования рекурсии.

## Структура проекта

```
.
├── data/
│   └── categories.csv           - Пример CSV-файла с данными
├── src/
│   ├── Interfaces/              - Интерфейсы
│   │   ├── ReaderInterface.php  - Интерфейс для чтения данных
│   │   ├── TreeBuilderInterface.php - Интерфейс для построения дерева
│   │   └── FormatterInterface.php - Интерфейс для форматирования
│   ├── CsvReader.php            - Чтение данных из CSV
│   ├── TreeBuilder.php          - Построение древовидной структуры без рекурсии
│   └── JsonFormatter.php        - Форматирование в JSON
├── index.php                    - Точка входа
├── README.MD                    - Описание задачи
└── USAGE.md                     - Руководство по использованию
```

## Принципы и паттерны, используемые в решении

1. **Принцип единственной ответственности (SRP)** - каждый класс отвечает только за свою задачу:
   - `CsvReader` - чтение данных из CSV
   - `TreeBuilder` - построение дерева
   - `JsonFormatter` - форматирование в JSON

2. **Принцип открытости/закрытости (OCP)** - можно расширить функциональность без изменения существующего кода:
   - Можно добавить новые форматтеры, реализующие `FormatterInterface`
   - Можно добавить новые источники данных, реализующие `ReaderInterface`

3. **Принцип подстановки Лисков (LSP)** - интерфейсы определяют контракты, которые реализуют классы.

4. **Принцип разделения интерфейса (ISP)** - интерфейсы компактны и специализированы.

5. **Принцип инверсии зависимостей (DIP)** - зависимость от абстракций, а не от конкретных реализаций.

6. **Паттерн Стратегия** - различные алгоритмы могут быть заменены во время выполнения.

## Запуск

```bash
# Запуск с использованием файла по умолчанию (data/categories.csv)
php index.php

# Запуск с указанием пути к CSV файлу
php index.php /path/to/your/file.csv
```

## Пример использования API

```php
<?php
// Автозагрузка классов
require_once 'index.php';

// Создаем экземпляр класса для чтения CSV
$reader = new MegaGroup\CsvReader('data/categories.csv');

// Читаем данные из CSV файла
$data = $reader->read();

// Создаем построитель дерева
$treeBuilder = new MegaGroup\TreeBuilder();

// Строим дерево из данных
$tree = $treeBuilder->buildTree($data);

// Создаем форматер JSON
$formatter = new MegaGroup\JsonFormatter();

// Форматируем дерево в JSON и выводим
$json = $formatter->format($tree);

echo $json;
```

## Расширение функциональности

### Добавление нового источника данных

Пример реализации чтения из XML:

```php
<?php
namespace MegaGroup;

use MegaGroup\Interfaces\ReaderInterface;

class XmlReader implements ReaderInterface
{
    private string $filePath;
    
    public function __construct(string $filePath)
    {
        $this->filePath = $filePath;
    }
    
    public function read(): array
    {
        // Реализация чтения из XML
        // ...
        
        return $data;
    }
}
```

### Добавление нового формата вывода

Пример реализации вывода в YAML:

```php
<?php
namespace MegaGroup;

use MegaGroup\Interfaces\FormatterInterface;

class YamlFormatter implements FormatterInterface
{
    public function format(array $data): string
    {
        // Реализация форматирования в YAML
        // ...
        
        return $yamlString;
    }
}
```
