<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "storico".
 *
 * @property int $id
 * @property int|null $id_cliente
 * @property int|null $id_operazione
 * @property string|null $tipo_operazione
 *
 * @property User $cliente
 * @property Conto $operazione
 */
class Storico extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'storico';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_cliente', 'id_operazione', 'tipo_operazione'], 'default', 'value' => null],
            [['id_cliente', 'id_operazione'], 'integer'],
            [['tipo_operazione'], 'string', 'max' => 255],
            [['id_cliente'], 'exist', 'skipOnError' => true, 'targetClass' => User::class, 'targetAttribute' => ['id_cliente' => 'id']],
            [['id_operazione'], 'exist', 'skipOnError' => true, 'targetClass' => Conto::class, 'targetAttribute' => ['id_operazione' => 'id']],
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
            'id_operazione' => 'Id Operazione',
            'tipo_operazione' => 'Tipo Operazione',
        ];
    }

    /**
     * Gets query for [[Cliente]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCliente()
    {
        return $this->hasOne(User::class, ['id' => 'id_cliente']);
    }

    /**
     * Gets query for [[Operazione]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getOperazione()
    {
        return $this->hasOne(Conto::class, ['id' => 'id_operazione']);
    }

}
