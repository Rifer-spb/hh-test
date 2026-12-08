<?php

class m200101_100876_insert_legals_into_users extends \yii\db\Migration
{
    private $tableNameUsers = '{{%users}}';
    private $tableAuthAssignment = '{{%auth_assignment}}';

    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        try {
            $this->insert($this->tableNameUsers, [
                'id' => 1,
                'username' => 79112223344,
                'status' => 10,
            ]);
            $this->insert($this->tableNameUsers, [
                'id' => 2,
                'username' => 79223334455,
                'status' => 10,
            ]);

            $this->insert($this->tableAuthAssignment, [
                'item_name' => 'legal',
                'user_id' => 1,
                'created_at' => time(),
            ]);

            $this->insert($this->tableAuthAssignment, [
                'item_name' => 'legal',
                'user_id' => 2,
                'created_at' => time(),
            ]);

            $this->execute("SELECT setval(
                pg_get_serial_sequence('{$this->tableNameUsers}', 'id'),
                (SELECT MAX(id) FROM {$this->tableNameUsers})
            )");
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
        $this->delete($this->tableNameUsers, ['id' => 1]);
        $this->delete($this->tableNameUsers, ['id' => 2]);

        $this->delete($this->tableNameUsers, ['user_id' => 1]);
        $this->delete($this->tableNameUsers, ['user_id' => 2]);
    }
}
