<?php

namespace MegaGroup\Interfaces;

/**
 * Интерфейс для чтения данных из источника
 */
interface ReaderInterface
{
    /**
     * Читает данные из источника
     *
     * @return array Массив прочитанных данных
     */
    public function read(): array;
}
