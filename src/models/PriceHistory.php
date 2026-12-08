<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "price_history".
 *
 * @property int $id
 * @property int $model_id
 * @property float $price
 * @property string $source
 * @property string|null $created_at
 *
 * @property BookableModel $model
 */
class PriceHistory extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'price_history';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['source'], 'default', 'value' => 'manual'],
            [['model_id', 'price'], 'required'],
            [['model_id'], 'integer'],
            [['price'], 'number'],
            [['created_at'], 'safe'],
            [['source'], 'string', 'max' => 30],
            [['model_id'], 'exist', 'skipOnError' => true, 'targetClass' => BookableModel::class, 'targetAttribute' => ['model_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'model_id' => 'Model ID',
            'price' => 'Price',
            'source' => 'Source',
            'created_at' => 'Created At',
        ];
    }

    /**
     * Gets query for [[Model]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getModel()
    {
        return $this->hasOne(BookableModel::class, ['id' => 'model_id']);
    }

}
