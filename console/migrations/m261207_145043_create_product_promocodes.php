<?php

use yii\db\Migration;

class m261207_145043_create_product_promocodes extends Migration
{
    private $tableName = '{{%product_promocodes}}';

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
                'name' => $this->string()->notNull(),
                'value' => $this->tinyInteger()->notNull(),
                'expired_at' => $this->timestamp()->null(),
                'min_price' => $this->decimal(10,2)->check('min_price IS NULL OR min_price > 0'),
            ], $tableOptions);

            $this->insert($this->tableName, [
                'name' => 'black',
                'value' => 15,
                'expired_at' => date('Y-m-d H:i:s', strtotime('+1 year')),
                'min_price' => 5000,
            ]);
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
