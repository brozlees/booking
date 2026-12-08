<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "model_option".
 *
 * @property int $id
 * @property int $model_id
 * @property int $option_id
 * @property float|null $price_override
 * @property string|null $created_at
 *
 * @property BookableModel $model
 * @property Option $option
 */
class ModelOption extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'model_option';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['price_override'], 'default', 'value' => null],
            [['model_id', 'option_id'], 'required'],
            [['model_id', 'option_id'], 'integer'],
            [['price_override'], 'number'],
            [['created_at'], 'safe'],
            [['model_id', 'option_id'], 'unique', 'targetAttribute' => ['model_id', 'option_id']],
            [['model_id'], 'exist', 'skipOnError' => true, 'targetClass' => BookableModel::class, 'targetAttribute' => ['model_id' => 'id']],
            [['option_id'], 'exist', 'skipOnError' => true, 'targetClass' => Option::class, 'targetAttribute' => ['option_id' => 'id']],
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
            'option_id' => 'Option ID',
            'price_override' => 'Price Override',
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

    /**
     * Gets query for [[Option]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getOption()
    {
        return $this->hasOne(Option::class, ['id' => 'option_id']);
    }

}
