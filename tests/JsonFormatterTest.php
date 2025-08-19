<?php

namespace MegaGroup\Tests;

use MegaGroup\JsonFormatter;
use PHPUnit\Framework\TestCase;

/**
 * Тест для класса JsonFormatter
 */
class JsonFormatterTest extends TestCase
{
    /**
     * Тестовые данные для форматирования
     */
    private array $testData = [
        '1' => [
            'name' => 'Root',
            'children' => [
                '2' => [
                    'name' => 'Child',
                    'children' => [
                        '3' => [
                            'name' => 'Grandchild'
                        ]
                    ]
                ]
            ]
        ]
    ];
    
    public function testFormatReturnsValidJson(): void
    {
        $formatter = new JsonFormatter();
        $result = $formatter->format($this->testData);
        
        // Проверяем, что результат - это строка
        $this->assertIsString($result);
        
        // Проверяем, что результат можно декодировать обратно в массив
        $decodedData = json_decode($result, true);
        $this->assertNotNull($decodedData);
        $this->assertIsArray($decodedData);
        
        // Проверяем структуру декодированных данных
        $this->assertArrayHasKey('1', $decodedData);
        $this->assertEquals('Root', $decodedData['1']['name']);
        $this->assertArrayHasKey('children', $decodedData['1']);
    }
    
    public function testFormatWithEmptyData(): void
    {
        $formatter = new JsonFormatter();
        $result = $formatter->format([]);
        
        // Пустой массив на входе должен давать пустой объект JSON на выходе
        $this->assertEquals('{}', $result);
    }
    
    public function testFormatWithCustomIndentation(): void
    {
        // Создаем форматтер с настроенной шириной отступа
        $formatter = new JsonFormatter(4);
        $result = $formatter->format($this->testData);
        
        // Проверяем, что результат содержит форматирование
        $this->assertStringContainsString('    ', $result);  // 4 пробела
    }
}
