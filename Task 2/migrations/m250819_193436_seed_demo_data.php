<?php

use yii\db\Migration;

class m250819_193436_seed_demo_data extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->batchInsert('contact', ['id', 'first_name', 'last_name'], [
            [15, 'Иван', 'Петров'],
            [25, 'Наталья', 'Сидорова'],
        ]);

        $this->batchInsert('deal', ['id', 'name', 'amount'], [
            [1,  'Пока думают', 4000],
            [14, 'Хотят светильник', null],
        ]);

        $this->batchInsert('deal_contact', ['deal_id', 'contact_id'], [
            [1, 15],
            [14, 25],
            [1, 25],
        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->delete('deal_contact');
        $this->delete('deal');
        $this->delete('contact');

        echo "m250819_193436_seed_demo_data cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m250819_193436_seed_demo_data cannot be reverted.\n";

        return false;
    }
    */
}
