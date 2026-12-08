<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%products}}`.
 */
class m261207_142019_create_products_table extends Migration
{
    private $tableNameProducts = '{{%products}}';
    private $tableNameCategoryProducts = '{{%category_products}}';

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

            $this->createTable($this->tableNameProducts, [
                'id' => $this->primaryKey(),
                'legal_id' => $this->integer()->notNull(),
                'name' => $this->string()->notNull(),
                'price' => $this->decimal(10, 2)->notNull()->check('price > 0'),
            ], $tableOptions);

            $this->addForeignKey('fk-products-legal_id', $this->tableNameProducts,
                'legal_id', '{{%users}}', 'id');

            $this->insert($this->tableNameProducts, ['id' => 1, 'legal_id' => 1, 'name' => 'Mercedes', 'price' => 1500000]);
            $this->insert($this->tableNameProducts, ['id' => 2, 'legal_id' => 1, 'name' => 'Bmw', 'price' => 1000000]);

            $this->insert($this->tableNameProducts, ['id' => 3, 'legal_id' => 2, 'name' => 'Acer', 'price' => 50000]);
            $this->insert($this->tableNameProducts, ['id' => 4, 'legal_id' => 2, 'name' => 'Macbook', 'price' => 150000]);

            $this->createTable($this->tableNameCategoryProducts, [
                'id' => $this->primaryKey(),
                'category_id' => $this->integer()->notNull(),
                'product_id' => $this->integer()->notNull(),
            ], $tableOptions);

            $this->addForeignKey('fk-category_products-category_id', $this->tableNameCategoryProducts,
                'category_id', '{{%categories}}', 'id');
            $this->addForeignKey('fk-category_products-product_id', $this->tableNameCategoryProducts,
                'product_id', $this->tableNameProducts, 'id');

            $this->insert($this->tableNameCategoryProducts, ['category_id' => 3, 'product_id' => 1]);
            $this->insert($this->tableNameCategoryProducts, ['category_id' => 3, 'product_id' => 2]);
            $this->insert($this->tableNameCategoryProducts, ['category_id' => 5, 'product_id' => 3]);
            $this->insert($this->tableNameCategoryProducts, ['category_id' => 5, 'product_id' => 4]);
            $this->insert($this->tableNameCategoryProducts, ['category_id' => 6, 'product_id' => 4]);
        } catch (\Throwable $e) {
            $this->dropForeignKey('fk-products-legal_id', $this->tableNameProducts);
            $this->dropForeignKey('fk-category_products-category_id', $this->tableNameCategoryProducts);
            $this->dropForeignKey('fk-category_products-product_id', $this->tableNameCategoryProducts);
            $this->safeDown();
            throw $e;
        }
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        if ($this->db->getTableSchema($this->tableNameCategoryProducts, true) !== null) {
            $this->dropTable($this->tableNameCategoryProducts);
        }

        if ($this->db->getTableSchema($this->tableNameProducts, true) !== null) {
            $this->dropTable($this->tableNameProducts);
        }
    }
}
