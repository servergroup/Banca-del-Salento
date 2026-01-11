<?php

use yii\db\Migration;

class m260106_133302_users_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {

         $this->createTable('user',[
            'id'=>$this->primaryKey(),
            'nome'=>$this->string(),
            'cognome'=>$this->string(),
            'username'=>$this->string(),
            'password'=>$this->string(),
        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
       $this->dropTable('user');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m260106_133302_users_table cannot be reverted.\n";

        return false;
    }
    */
}
