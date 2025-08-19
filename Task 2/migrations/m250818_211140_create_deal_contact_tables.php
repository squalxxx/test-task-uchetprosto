<?php

use yii\db\Migration;

class m250818_211140_create_deal_contact_tables extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('deal', [
            'id' => $this->primaryKey(),
            'name' => $this->string()->notNull(),
            'amount' => $this->integer(),
        ]);

        $this->createTable('contact', [
            'id' => $this->primaryKey(),
            'first_name' => $this->string()->notNull(),
            'last_name' => $this->string(),
        ]);

        $this->createTable('deal_contact', [
            'deal_id' => $this->integer()->notNull(),
            'contact_id' => $this->integer()->notNull(),
            'PRIMARY KEY(deal_id, contact_id)',
        ]);

        // SQLite не поддерживает addForeignKey() в Yii2, поэтому оставляем только структуру таблиц
        // $this->addForeignKey('fk-dc-deal_id', 'deal_contact', 'deal_id', 'deal', 'id', 'CASCADE');
        // $this->addForeignKey('fk-dc-contact_id', 'deal_contact', 'contact_id', 'contact', 'id', 'CASCADE');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        // $this->dropForeignKey('fk-dc-deal_id', 'deal_contact');
        // $this->dropForeignKey('fk-dc-contact_id', 'deal_contact');

        $this->dropTable('deal');
        $this->dropTable('contact');
        $this->dropTable('deal_contact');

        echo "m250818_211140_create_deal_contact_tables cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m250818_211140_create_deal_contact_tables cannot be reverted.\n";

        return false;
    }
    */
}
