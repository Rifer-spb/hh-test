<?php

use yii\db\Migration;

class m261207_145251_create_order_promo extends Migration
{
    private $tableName = '{{%order_promo}}';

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
                'id' => $this->tinyInteger()->unsigned()->notNull(),
                'min_sum_sale_price' => $this->decimal(10, 2)->null()->check('min_sum_sale_price IS NULL OR min_sum_sale_price > 0'),
            ], $tableOptions);

            $this->insert($this->tableName, ['id' => 1, 'min_sum_sale_price' => 50000]);
        } catch (\Throwable $e) {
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
