<?php

namespace MegaGroup;

use MegaGroup\Interfaces\FormatterInterface;

/**
 * Класс для форматирования данных в JSON
 */
class JsonFormatter implements FormatterInterface
{
    /**
     * Глубина отступа для форматирования
     * @var int
     */
    private int $indentWidth;
    
    /**
     * Конструктор
     *
     * @param int $indentWidth Количество пробелов для отступа (по умолчанию 2)
     */
    public function __construct(int $indentWidth = 2)
    {
        $this->indentWidth = $indentWidth;
    }
    
    /**
     * Форматирует данные в JSON
     *
     * @param array $data Данные для форматирования
     * @return string JSON представление данных
     */
    public function format(array $data): string
    {
        // Если массив пустой, возвращаем пустой объект JSON
        if (empty($data)) {
            return '{}';
        }
        
        // Используем встроенные функции PHP для кодирования в JSON с форматированием
        return json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    }
}
