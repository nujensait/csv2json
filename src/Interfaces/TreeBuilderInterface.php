<?php

namespace MegaGroup\Interfaces;

/**
 * Интерфейс для построения древовидной структуры
 */
interface TreeBuilderInterface
{
    /**
     * Строит древовидную структуру из плоских данных
     *
     * @param array $data Плоские данные
     * @return array Древовидная структура
     */
    public function buildTree(array $data): array;
}
