<?php

use yii\db\Migration;

class m260107_095915_table_conto extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('conto',[
            'id'=>$this->primaryKey(),
            'id_cliente'=>$this->integer(),
            'saldo'=>$this->double(),
            'disponibile'=>$this->double(),
            'fido'=>$this->integer()
        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('conto');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m260107_095915_table_conto cannot be reverted.\n";

        return false;
    }
    */
}
