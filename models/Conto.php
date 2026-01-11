<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "conto".
 *
 * @property int $id
 * @property int|null $id_cliente
 * @property float|null $saldo
 * @property float|null $disponibile
 * @property int|null $fido
 */

//model relativo alla tabella conto
class Conto extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'conto';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_cliente', 'saldo', 'disponibile', 'fido'], 'default', 'value' => null],
            [['id_cliente', 'fido'], 'integer'],
            [['saldo', 'disponibile'], 'number'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'id_cliente' => 'Id Cliente',
            'saldo' => 'Saldo',
            'disponibile' => 'Disponibile',
            'fido' => 'Fido',
        ];
    }
}
