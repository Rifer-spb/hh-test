<?php

use yii\db\Migration;

class m261207_154220_legal_payments extends Migration
{
    private $tableName = '{{%legal_payments}}';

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
                'legal_id' => $this->integer()->notNull(),
                'payment_id' => $this->integer()->notNull(),
                'secret' => $this->string()->notNull(),
                'login' => $this->string()->notNull(),
                'password' => $this->string()->notNull(),
            ], $tableOptions);

            $this->addForeignKey('fk-legal_payments-legal_id', $this->tableName, 'legal_id', '{{%users}}', 'id');
            $this->addForeignKey('fk-payments-payment_id', $this->tableName, 'legal_id', '{{%payments}}', 'id');

            $this->insert($this->tableName, [
                'legal_id' => 1,
                'payment_id' => 1,
                'secret' => 'Какой то ключ',
                'login' => 'Какой логин',
                'password' => 'Какой то пароль',
            ]);

            $this->insert($this->tableName, [
                'legal_id' => 2,
                'payment_id' => 2,
                'secret' => 'Какой то ключ',
                'login' => 'Какой логин',
                'password' => 'Какой то пароль',
            ]);
        } catch (\Throwable $e) {
            $this->dropForeignKey('fk-legal_payments-legal_id', $this->tableName);
            $this->dropForeignKey('fk-payments-payment_id', $this->tableName);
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
