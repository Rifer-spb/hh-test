<?php

namespace Core\Entities;

use yii\db\ActiveQuery;
use yii\db\BatchQueryResult;

/**
 * Переопределенный класс ActiveQuery для добавления обязательных условий по умолчанию после ActiveRecord::find().
 * Переопределены все основные методы all, one, each и т.д.
 * В них добавлены обязательные условия - mandatoryConditions() для выборки, которые будут присутствовать в любом запросе.
 * Необходимо для централизованной фильтрации в любом запросе через ActiveRecord::find()
 * Во избежание конфликтов с alias, добавлены было именно в all, one и each для отслеживания alias-а таблицы, если он был задан.
 */
abstract class AbstractMandatoryQuery extends ActiveQuery
{
    /**
     * В функции указываются какие обязательные условия должны быть по умолчанию в выборке.
     *
     * @param string $alias
     * @return void
     */
    abstract protected function mandatoryConditions(string $alias): void;

    public function all($db = null): array
    {
        $this->loadMandatoryConditions();
        return parent::all($db);
    }

    public function one($db = null)
    {
        $this->loadMandatoryConditions();
        return parent::one($db);
    }

    public function each($batchSize = 100, $db = null): BatchQueryResult
    {
        $this->loadMandatoryConditions();
        return parent::each($batchSize, $db);
    }

    public function batch($batchSize = 100, $db = null): BatchQueryResult
    {
        $this->loadMandatoryConditions();
        return parent::batch($batchSize, $db);
    }

    public function count($q = '*', $db = null)
    {
        $this->loadMandatoryConditions();
        return parent::count($q, $db);
    }

    public function exists($db = null): bool
    {
        $this->loadMandatoryConditions();
        return parent::exists($db);
    }

    public function scalar($db = null)
    {
        $this->loadMandatoryConditions();
        return parent::scalar($db);
    }

    public function column($db = null): array
    {
        $this->loadMandatoryConditions();
        return parent::column($db);
    }

    public function sum($q, $db = null)
    {
        $this->loadMandatoryConditions();
        return parent::sum($q, $db);
    }

    public function average($q, $db = null)
    {
        $this->loadMandatoryConditions();
        return parent::average($q, $db);
    }

    public function min($q, $db = null)
    {
        $this->loadMandatoryConditions();
        return parent::min($q, $db);
    }

    public function max($q, $db = null)
    {
        $this->loadMandatoryConditions();
        return parent::max($q, $db);
    }

    private function loadMandatoryConditions(): void
    {
        $this->mandatoryConditions($this->getAlias());
    }

    /**
     * Получает установленный псевдоним у модели.
     * Важно вызывать ее именно перед выборкой, а не к примеру, на уровне вызова метода find(),
     * так как на этом этапе еще неизвестен псевдоним если его задали.
     *
     * @return string
     */
    private function getAlias(): string
    {
        list(, $alias) = $this->getTableNameAndAlias();
        return $alias;
    }
}
