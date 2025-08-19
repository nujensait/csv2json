<?php

namespace MegaGroup;

use MegaGroup\Interfaces\ReaderInterface;

/**
 * Класс для чтения данных из CSV файла
 */
class CsvReader implements ReaderInterface
{
    private string $filePath;
    
    /**
     * Конструктор
     *
     * @param string $filePath Путь к CSV файлу
     */
    public function __construct(string $filePath)
    {
        $this->filePath = $filePath;
    }
    
    /**
     * Читает данные из CSV файла
     *
     * @return array Массив строк из CSV файла
     * @throws \RuntimeException Если файл не существует или не может быть прочитан
     */
    public function read(): array
    {
        if (!file_exists($this->filePath)) {
            throw new \RuntimeException("Файл {$this->filePath} не существует");
        }
        
        $data = [];
        
        // Открываем файл для чтения
        if (($handle = fopen($this->filePath, "r")) !== false) {
            // Считываем заголовки (первая строка)
            $headers = fgetcsv($handle);
            
            if (!$headers) {
                throw new \RuntimeException("Не удалось прочитать заголовки из CSV файла");
            }
            
            // Преобразуем заголовки в нижний регистр для единообразия
            $headers = array_map('trim', array_map('strtolower', $headers));
            
            // Считываем данные из файла
            while (($row = fgetcsv($handle)) !== false) {
                // Если количество столбцов не совпадает с заголовками, пропускаем строку
                if (count($row) !== count($headers)) {
                    continue;
                }
                
                // Создаем ассоциативный массив для текущей строки
                $item = array_combine($headers, $row);
                
                // Добавляем элемент в результирующий массив
                $data[] = $item;
            }
            
            // Закрываем файл
            fclose($handle);
        } else {
            throw new \RuntimeException("Не удалось открыть файл {$this->filePath} для чтения");
        }
        
        return $data;
    }
}
