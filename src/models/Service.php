<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "service".
 *
 * @property int $id
 * @property int $object_id
 * @property int|null $service_category_id
 * @property string $name
 * @property string $slug
 * @property string|null $short_description
 * @property string|null $description
 * @property string|null $cover
 * @property float|null $price
 * @property string|null $price_unit
 * @property int|null $duration
 * @property int $is_active
 * @property int $sort_order
 * @property string|null $created_at
 * @property string|null $updated_at
 *
 * @property BookableObject $object
 * @property ServiceCategory $serviceCategory
 */
class Service extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'service';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['service_category_id', 'short_description', 'description', 'cover', 'price', 'price_unit', 'duration'], 'default', 'value' => null],
            [['is_active'], 'default', 'value' => 1],
            [['sort_order'], 'default', 'value' => 0],
            [['object_id', 'name', 'slug'], 'required'],
            [['object_id', 'service_category_id', 'duration', 'is_active', 'sort_order'], 'integer'],
            [['description'], 'string'],
            [['price'], 'number'],
            [['created_at', 'updated_at'], 'safe'],
            [['name', 'slug'], 'string', 'max' => 255],
            [['short_description', 'cover'], 'string', 'max' => 500],
            [['price_unit'], 'string', 'max' => 50],
            [['object_id', 'slug'], 'unique', 'targetAttribute' => ['object_id', 'slug']],
            [['service_category_id'], 'exist', 'skipOnError' => true, 'targetClass' => ServiceCategory::class, 'targetAttribute' => ['service_category_id' => 'id']],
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
            'service_category_id' => 'Service Category ID',
            'name' => 'Name',
            'slug' => 'Slug',
            'short_description' => 'Short Description',
            'description' => 'Description',
            'cover' => 'Cover',
            'price' => 'Price',
            'price_unit' => 'Price Unit',
            'duration' => 'Duration',
            'is_active' => 'Is Active',
            'sort_order' => 'Sort Order',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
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

    /**
     * Gets query for [[ServiceCategory]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getServiceCategory()
    {
        return $this->hasOne(ServiceCategory::class, ['id' => 'service_category_id']);
    }

}
