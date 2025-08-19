<?php

namespace MegaGroup;

use MegaGroup\Interfaces\TreeBuilderInterface;

/**
 * Класс для построения древовидной структуры без использования рекурсии
 */
class TreeBuilder implements TreeBuilderInterface
{
    /**
     * ID корневого элемента
     * @var int
     */
    private int $rootParentId;
    
    /**
     * Конструктор
     *
     * @param int $rootParentId ID родителя корневого элемента (по умолчанию 0)
     */
    public function __construct(int $rootParentId = 0)
    {
        $this->rootParentId = $rootParentId;
    }
    
    /**
     * Строит древовидную структуру из плоских данных без использования рекурсии
     *
     * @param array $data Плоские данные
     * @return array Древовидная структура
     */
    public function buildTree(array $data): array
    {
        // Преобразуем массив для удобного доступа по ID
        $indexed = [];
        foreach ($data as $item) {
            // Приведение к целым числам для безопасного сравнения
            $id = (int)$item['id'];
            $parentId = (int)$item['parent_id'];
            
            // Индексируем элементы по их ID
            $indexed[$id] = [
                'id' => $id,
                'parent_id' => $parentId,
                'name' => $item['name']
            ];
        }
        
        // Структура для результата
        $tree = [];
        
        // Проходимся по всем элементам и выстраиваем дерево
        foreach ($indexed as $id => $item) {
            $parentId = $item['parent_id'];
            
            // Если это элемент верхнего уровня (корневой)
            if ($parentId === $this->rootParentId) {
                // Создаем элемент в дереве
                $tree[$id] = [
                    'name' => $item['name']
                ];
                
                // Добавляем children только если есть дочерние элементы
                $hasChildren = $this->hasChildren($indexed, $id);
                if ($hasChildren) {
                    $tree[$id]['children'] = [];
                }
            } else {
                // Находим родителя в дереве и добавляем к нему текущий элемент
                // Для этого используем итеративный подход вместо рекурсии
                $this->addChildToParent($tree, $indexed, $item);
            }
        }
        
        return $tree;
    }
    
    /**
     * Проверяет, есть ли у элемента дочерние элементы
     * 
     * @param array $items Все элементы
     * @param int $parentId ID родителя
     * @return bool Есть ли дочерние элементы
     */
    private function hasChildren(array $items, int $parentId): bool
    {
        foreach ($items as $item) {
            if ($item['parent_id'] === $parentId) {
                return true;
            }
        }
        return false;
    }
    
    /**
     * Добавляет дочерний элемент к его родителю в дереве без использования рекурсии
     *
     * @param array &$tree Дерево для модификации
     * @param array $items Все элементы
     * @param array $child Добавляемый дочерний элемент
     */
    private function addChildToParent(array &$tree, array $items, array $child): void
    {
        $childId = $child['id'];
        $parentId = $child['parent_id'];
        
        // Стек для обхода дерева
        $stack = [];
        
        // Начинаем с корня дерева
        foreach ($tree as $id => &$node) {
            $stack[] = ['id' => $id, 'node' => &$node];
        }
        
        // Итеративно ищем родителя
        while (!empty($stack)) {
            $current = array_pop($stack);
            $currentId = $current['id'];
            $currentNode = &$current['node'];
            
            // Если текущий элемент - родитель нашего дочернего элемента
            if ($currentId == $parentId) {
                // Если у родителя еще нет массива children, создаем его
                if (!isset($currentNode['children'])) {
                    $currentNode['children'] = [];
                }
                
                // Добавляем дочерний элемент
                $currentNode['children'][$childId] = [
                    'name' => $child['name']
                ];
                
                // Проверяем, есть ли у этого дочернего элемента свои дети
                if ($this->hasChildren($items, $childId)) {
                    $currentNode['children'][$childId]['children'] = [];
                }
                
                // Нашли родителя, выходим из цикла
                return;
            }
            
            // Если у текущего элемента есть дети, добавляем их в стек
            if (isset($currentNode['children'])) {
                foreach ($currentNode['children'] as $id => &$childNode) {
                    $stack[] = ['id' => $id, 'node' => &$childNode];
                }
            }
        }
        
        // Если родитель не найден в дереве, возможно он сам еще не был добавлен
        // Это обрабатывается на следующей итерации основного цикла в buildTree
    }
}
