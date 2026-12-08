<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%category_discounts}}`.
 */
class m261207_134408_create_category_discounts_table extends Migration
{
    private $tableName = '{{%category_discounts}}';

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
                'category_id' => $this->integer()->notNull(),
                'begin_at' => $this->date()->notNull(),
                'end_at' => $this->date()->notNull()->check('end_at >= begin_at'),
                'value' => $this->tinyInteger()->unsigned()->notNull()->check('value > 0'),
            ], $tableOptions);

            $this->addForeignKey('fk-category_discounts-category_id', $this->tableName, 'category_id', '{{%categories}}', 'id');

            $this->insert($this->tableName, [
                'category_id' => 4,
                'begin_at' => date('Y-m-d'),
                'end_at' => date('Y-m-d', strtotime('+5 days')),
                'value' => 10
            ]);

            $this->insert($this->tableName, [
                'category_id' => 6,
                'begin_at' => date('Y-m-d'),
                'end_at' => date('Y-m-d', strtotime('+5 days')),
                'value' => 20
            ]);
        } catch (\Throwable $e) {
            $this->dropForeignKey('fk-category_discounts-category_id', $this->tableName);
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
