<?php

namespace MegaGroup\Tests;

use MegaGroup\CsvReader;
use PHPUnit\Framework\TestCase;

/**
 * Тест для класса CsvReader
 */
class CsvReaderTest extends TestCase
{
    private string $testCsvPath;
    
    protected function setUp(): void
    {
        // Создаем временный CSV-файл для тестирования
        $this->testCsvPath = __DIR__ . '/test_data.csv';
        $csvContent = "id,parent_id,name\n1,0,Test1\n2,1,\"Test 2\"\n3,1,Test3";
        
        file_put_contents($this->testCsvPath, $csvContent);
    }
    
    protected function tearDown(): void
    {
        // Удаляем временный файл после тестирования
        if (file_exists($this->testCsvPath)) {
            unlink($this->testCsvPath);
        }
    }
    
    public function testReadReturnsCorrectData(): void
    {
        $reader = new CsvReader($this->testCsvPath);
        $result = $reader->read();
        
        $this->assertIsArray($result);
        $this->assertCount(3, $result);
        
        // Проверяем первую строку
        $this->assertEquals('1', $result[0]['id']);
        $this->assertEquals('0', $result[0]['parent_id']);
        $this->assertEquals('Test1', $result[0]['name']);
        
        // Проверяем вторую строку (с кавычками)
        $this->assertEquals('2', $result[1]['id']);
        $this->assertEquals('1', $result[1]['parent_id']);
        $this->assertEquals('Test 2', $result[1]['name']);
    }
    
    public function testReadThrowsExceptionWhenFileNotFound(): void
    {
        $this->expectException(\RuntimeException::class);
        
        $reader = new CsvReader('non_existent_file.csv');
        $reader->read();
    }
}
