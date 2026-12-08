<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%categories}}`.
 */
class m261207_132303_create_categories_table extends Migration
{
    private $tableName = '{{%categories}}';

    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        try {
            $tableOptions = null;
            if ($this->db->driverName === 'mysql') {
                $tableOptions = 'CHARACTER SET utf8 COLLATE utf8_general_ci ENGINE=InnoDB'; //utf8_unicode_ci
            }

            $this->createTable($this->tableName, [
                'id' => $this->primaryKey(),
                'parent_id' => $this->integer(),
                'name' => $this->string()->notNull(),
                'display' => $this->boolean()->notNull()->defaultValue(true),
            ], $tableOptions);

            $this->addForeignKey('fk-categories-parent_id', $this->tableName, 'parent_id', $this->tableName, 'id');

            $this->insert($this->tableName, ['id' => 1, 'name' => 'Транспорт']);
            $this->insert($this->tableName, ['id' => 2, 'name' => 'Грузовики', 'parent_id' => 1]);
            $this->insert($this->tableName, ['id' => 3, 'name' => 'Легковые', 'parent_id' => 1]);
            $this->insert($this->tableName, ['id' => 4, 'name' => 'Ноутбуки']);
            $this->insert($this->tableName, ['id' => 5, 'name' => 'Игровые', 'parent_id' => 4]);
            $this->insert($this->tableName, ['id' => 6, 'name' => 'Ультра тонкие', 'parent_id' => 4]);
        } catch (\Throwable $e) {
            $this->dropForeignKey('fk-categories-parent_id', $this->tableName);
            $this->safeDown();
            throw $e;
        }
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        if ($this->db->getTableSchema($this->tableName, true) !== null) {
            $this->dropTable($this->tableName);
        }
    }
}
