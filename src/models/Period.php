<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "period".
 *
 * @property int $id
 * @property int $model_id
 * @property int|null $season_id
 * @property string $date_from
 * @property string $date_to
 * @property float $price
 * @property int $is_active
 * @property string|null $created_at
 * @property string|null $updated_at
 *
 * @property BookableModel $model
 * @property Season $season
 */
class Period extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'period';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['season_id'], 'default', 'value' => null],
            [['is_active'], 'default', 'value' => 1],
            [['model_id', 'date_from', 'date_to', 'price'], 'required'],
            [['model_id', 'season_id', 'is_active'], 'integer'],
            [['date_from', 'date_to', 'created_at', 'updated_at'], 'safe'],
            [['price'], 'number'],
            [['model_id'], 'exist', 'skipOnError' => true, 'targetClass' => BookableModel::class, 'targetAttribute' => ['model_id' => 'id']],
            [['season_id'], 'exist', 'skipOnError' => true, 'targetClass' => Season::class, 'targetAttribute' => ['season_id' => 'id']],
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
            'season_id' => 'Season ID',
            'date_from' => 'Date From',
            'date_to' => 'Date To',
            'price' => 'Price',
            'is_active' => 'Is Active',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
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
     * Gets query for [[Season]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getSeason()
    {
        return $this->hasOne(Season::class, ['id' => 'season_id']);
    }

}
