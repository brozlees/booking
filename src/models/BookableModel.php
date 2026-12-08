<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "bookable_model".
 *
 * @property int $id
 * @property int $object_id
 * @property int|null $building_id
 * @property int|null $category_id
 * @property string $type
 * @property string $name
 * @property string|null $code
 * @property string|null $description
 * @property float $base_price
 * @property int|null $capacity
 * @property int|null $duration
 * @property int $is_active
 * @property int $sort_order
 * @property string|null $created_at
 * @property string|null $updated_at
 *
 * @property BookingItem[] $bookingItems
 * @property Building $building
 * @property Category $category
 * @property ModelOption[] $modelOptions
 * @property BookableObject $object
 * @property Option[] $options
 * @property Period[] $periods
 * @property PriceHistory[] $priceHistories
 */
class BookableModel extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'bookable_model';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['building_id', 'category_id', 'code', 'description', 'capacity', 'duration'], 'default', 'value' => null],
            [['type'], 'default', 'value' => 'room'],
            [['base_price'], 'default', 'value' => 0.00],
            [['is_active'], 'default', 'value' => 1],
            [['sort_order'], 'default', 'value' => 0],
            [['object_id', 'name'], 'required'],
            [['object_id', 'building_id', 'category_id', 'capacity', 'duration', 'is_active', 'sort_order'], 'integer'],
            [['description'], 'string'],
            [['base_price'], 'number'],
            [['created_at', 'updated_at'], 'safe'],
            [['type'], 'string', 'max' => 30],
            [['name'], 'string', 'max' => 255],
            [['code'], 'string', 'max' => 50],
            [['object_id', 'code'], 'unique', 'targetAttribute' => ['object_id', 'code']],
            [['building_id'], 'exist', 'skipOnError' => true, 'targetClass' => Building::class, 'targetAttribute' => ['building_id' => 'id']],
            [['category_id'], 'exist', 'skipOnError' => true, 'targetClass' => Category::class, 'targetAttribute' => ['category_id' => 'id']],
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
            'building_id' => 'Building ID',
            'category_id' => 'Category ID',
            'type' => 'Type',
            'name' => 'Name',
            'code' => 'Code',
            'description' => 'Description',
            'base_price' => 'Base Price',
            'capacity' => 'Capacity',
            'duration' => 'Duration',
            'is_active' => 'Is Active',
            'sort_order' => 'Sort Order',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    /**
     * Gets query for [[BookingItems]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getBookingItems()
    {
        return $this->hasMany(BookingItem::class, ['model_id' => 'id']);
    }

    /**
     * Gets query for [[Building]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getBuilding()
    {
        return $this->hasOne(Building::class, ['id' => 'building_id']);
    }

    /**
     * Gets query for [[Category]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCategory()
    {
        return $this->hasOne(Category::class, ['id' => 'category_id']);
    }

    /**
     * Gets query for [[ModelOptions]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getModelOptions()
    {
        return $this->hasMany(ModelOption::class, ['model_id' => 'id']);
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
     * Gets query for [[Options]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getOptions()
    {
        return $this->hasMany(Option::class, ['id' => 'option_id'])->viaTable('model_option', ['model_id' => 'id']);
    }

    /**
     * Gets query for [[Periods]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPeriods()
    {
        return $this->hasMany(Period::class, ['model_id' => 'id']);
    }

    /**
     * Gets query for [[PriceHistories]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPriceHistories()
    {
        return $this->hasMany(PriceHistory::class, ['model_id' => 'id']);
    }

}
