<?php

namespace MegaGroup\Tests;

use MegaGroup\TreeBuilder;
use PHPUnit\Framework\TestCase;

/**
 * Тест для класса TreeBuilder
 */
class TreeBuilderTest extends TestCase
{
    /**
     * Тестовые данные для построения дерева
     */
    private array $testData = [
        [
            'id' => '1',
            'parent_id' => '0',
            'name' => 'Электроника'
        ],
        [
            'id' => '2',
            'parent_id' => '1',
            'name' => 'Мобильные телефоны'
        ],
        [
            'id' => '3',
            'parent_id' => '1',
            'name' => 'Компьютеры и ноутбуки'
        ],
        [
            'id' => '7',
            'parent_id' => '2',
            'name' => 'Смартфоны'
        ]
    ];
    
    public function testBuildTreeCreatesCorrectStructure(): void
    {
        $treeBuilder = new TreeBuilder();
        $result = $treeBuilder->buildTree($this->testData);
        
        // Проверяем наличие корня дерева
        $this->assertArrayHasKey('1', $result);
        $this->assertEquals('Электроника', $result['1']['name']);
        
        // Проверяем наличие детей
        $this->assertArrayHasKey('children', $result['1']);
        $this->assertArrayHasKey('2', $result['1']['children']);
        $this->assertArrayHasKey('3', $result['1']['children']);
        
        // Проверяем имена детей
        $this->assertEquals('Мобильные телефоны', $result['1']['children']['2']['name']);
        $this->assertEquals('Компьютеры и ноутбуки', $result['1']['children']['3']['name']);
        
        // Проверяем вложенное дерево
        $this->assertArrayHasKey('children', $result['1']['children']['2']);
        $this->assertArrayHasKey('7', $result['1']['children']['2']['children']);
        $this->assertEquals('Смартфоны', $result['1']['children']['2']['children']['7']['name']);
    }
    
    public function testBuildTreeWithEmptyData(): void
    {
        $treeBuilder = new TreeBuilder();
        $result = $treeBuilder->buildTree([]);
        
        // Пустой массив на входе должен давать пустой массив на выходе
        $this->assertIsArray($result);
        $this->assertEmpty($result);
    }
    
    public function testBuildTreeWithCustomRootParentId(): void
    {
        // Тестовые данные с другим корневым ID
        $customData = [
            [
                'id' => '1',
                'parent_id' => '999', // Корневой родитель = 999
                'name' => 'Root'
            ],
            [
                'id' => '2',
                'parent_id' => '1',
                'name' => 'Child'
            ]
        ];
        
        // Используем 999 как корневой родительский ID
        $treeBuilder = new TreeBuilder(999);
        $result = $treeBuilder->buildTree($customData);
        
        // Проверяем, что дерево построено правильно
        $this->assertArrayHasKey('1', $result);
        $this->assertEquals('Root', $result['1']['name']);
        $this->assertArrayHasKey('children', $result['1']);
        $this->assertArrayHasKey('2', $result['1']['children']);
        $this->assertEquals('Child', $result['1']['children']['2']['name']);
    }
}
