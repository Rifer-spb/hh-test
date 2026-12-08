<?php

use yii\db\Migration;

class m261207_154148_payments extends Migration
{
    private $tableName = '{{%payments}}';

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
            ], $tableOptions);

            $this->insert($this->tableName, ['id' => 1, 'name' => 'PayKeeper']);
            $this->insert($this->tableName, ['id' => 2, 'name' => 'СБП']);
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
