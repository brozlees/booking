<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "option".
 *
 * @property int $id
 * @property int $object_id
 * @property string $name
 * @property string|null $description
 * @property float $price
 * @property string $price_type
 * @property int $is_active
 * @property int $sort_order
 * @property string|null $created_at
 * @property string|null $updated_at
 *
 * @property BookingOption[] $bookingOptions
 * @property ModelOption[] $modelOptions
 * @property BookableModel[] $models
 * @property BookableObject $object
 */
class Option extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'option';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['description'], 'default', 'value' => null],
            [['price'], 'default', 'value' => 0.00],
            [['price_type'], 'default', 'value' => 'per_stay'],
            [['is_active'], 'default', 'value' => 1],
            [['sort_order'], 'default', 'value' => 0],
            [['object_id', 'name'], 'required'],
            [['object_id', 'is_active', 'sort_order'], 'integer'],
            [['description'], 'string'],
            [['price'], 'number'],
            [['created_at', 'updated_at'], 'safe'],
            [['name'], 'string', 'max' => 255],
            [['price_type'], 'string', 'max' => 20],
            [['object_id'], 'exist', 'skipOnError' => true, 'targetClass' => BookableObject::class, 'targetAttribute' => ['object_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'object_id' => 'Object ID',
            'name' => 'Name',
            'description' => 'Description',
            'price' => 'Price',
            'price_type' => 'Price Type',
            'is_active' => 'Is Active',
            'sort_order' => 'Sort Order',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    /**
     * Gets query for [[BookingOptions]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getBookingOptions()
    {
        return $this->hasMany(BookingOption::class, ['option_id' => 'id']);
    }

    /**
     * Gets query for [[ModelOptions]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getModelOptions()
    {
        return $this->hasMany(ModelOption::class, ['option_id' => 'id']);
    }

    /**
     * Gets query for [[Models]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getModels()
    {
        return $this->hasMany(BookableModel::class, ['id' => 'model_id'])->viaTable('model_option', ['option_id' => 'id']);
    }

    /**
     * Gets query for [[Object]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getObject()
    {
        return $this->hasOne(BookableObject::class, ['id' => 'object_id']);
    }

}
