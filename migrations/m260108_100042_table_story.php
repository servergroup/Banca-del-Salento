<?php

use yii\db\Migration;

class m260108_100042_table_story extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('storico',[
            'id'=>$this->primaryKey(),
            'id_cliente'=>$this->integer(),
            'id_operazione'=>$this->integer(),
            'tipo_operazione'=>$this->string()
        ]);

        $this->addForeignKey(
            'fk_id_cliente',
            'storico',
            'id_cliente',
            'user',
            'id',
            $delete=null,
            $update=null
        );

        $this->addForeignKey(
            'fk_id_operazione',
            'storico',
            'id_operazione',
            'conto',
            'id',
            $delete=null,
            $update=null
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropForeignKey('fk_id_cliente','storico');
        $this->dropForeignKey('fk_id_operazione','storico');


        $this->dropTable('storico');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m260108_100042_table_story cannot be reverted.\n";

        return false;
    }
    */
}
