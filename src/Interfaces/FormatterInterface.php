<?php

namespace MegaGroup\Interfaces;

/**
 * Интерфейс для форматирования данных
 */
interface FormatterInterface
{
    /**
     * Форматирует данные в указанный формат
     *
     * @param array $data Данные для форматирования
     * @return string Отформатированные данные
     */
    public function format(array $data): string;
}
