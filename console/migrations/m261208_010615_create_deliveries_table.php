<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%deliveries}}`.
 */
class m261208_010615_create_deliveries_table extends Migration
{
    private $tableName = '{{%deliveries}}';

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
                'price' => $this->decimal(10, 2)->notNull(),
            ], $tableOptions);

            $this->insert($this->tableName, [
                'id' => 1,
                'name' => 'Почта России',
                'price' => 700,
            ]);

            $this->insert($this->tableName, [
                'id' => 2,
                'name' => 'СДЕК',
                'price' => 5000,
            ]);

            $this->insert($this->tableName, [
                'id' => 3,
                'name' => 'Экспресс-доставка',
                'price' => 15000,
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
