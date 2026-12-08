<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "promotion".
 *
 * @property int $id
 * @property int $object_id
 * @property int|null $category_id
 * @property string $name
 * @property string|null $description
 * @property string $discount_type
 * @property float $discount_value
 * @property string $date_from
 * @property string $date_to
 * @property int $is_active
 * @property string|null $created_at
 * @property string|null $updated_at
 *
 * @property Category $category
 * @property BookableObject $object
 */
class Promotion extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'promotion';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['category_id', 'description'], 'default', 'value' => null],
            [['discount_type'], 'default', 'value' => 'percent'],
            [['is_active'], 'default', 'value' => 1],
            [['object_id', 'name', 'discount_value', 'date_from', 'date_to'], 'required'],
            [['object_id', 'category_id', 'is_active'], 'integer'],
            [['description'], 'string'],
            [['discount_value'], 'number'],
            [['date_from', 'date_to', 'created_at', 'updated_at'], 'safe'],
            [['name'], 'string', 'max' => 255],
            [['discount_type'], 'string', 'max' => 20],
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
            'category_id' => 'Category ID',
            'name' => 'Name',
            'description' => 'Description',
            'discount_type' => 'Discount Type',
            'discount_value' => 'Discount Value',
            'date_from' => 'Date From',
            'date_to' => 'Date To',
            'is_active' => 'Is Active',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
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
     * Gets query for [[Object]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getObject()
    {
        return $this->hasOne(BookableObject::class, ['id' => 'object_id']);
    }

}
