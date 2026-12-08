<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "service_category".
 *
 * @property int $id
 * @property int $object_id
 * @property int|null $parent_id
 * @property string $name
 * @property string $slug
 * @property string|null $description
 * @property int $sort_order
 * @property string|null $created_at
 * @property string|null $updated_at
 *
 * @property BookableObject $object
 * @property ServiceCategory $parent
 * @property ServiceCategory[] $serviceCategories
 * @property Service[] $services
 */
class ServiceCategory extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'service_category';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['parent_id', 'description'], 'default', 'value' => null],
            [['sort_order'], 'default', 'value' => 0],
            [['object_id', 'name', 'slug'], 'required'],
            [['object_id', 'parent_id', 'sort_order'], 'integer'],
            [['description'], 'string'],
            [['created_at', 'updated_at'], 'safe'],
            [['name', 'slug'], 'string', 'max' => 255],
            [['object_id', 'slug'], 'unique', 'targetAttribute' => ['object_id', 'slug']],
            [['object_id'], 'exist', 'skipOnError' => true, 'targetClass' => BookableObject::class, 'targetAttribute' => ['object_id' => 'id']],
            [['parent_id'], 'exist', 'skipOnError' => true, 'targetClass' => ServiceCategory::class, 'targetAttribute' => ['parent_id' => 'id']],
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
            'parent_id' => 'Parent ID',
            'name' => 'Name',
            'slug' => 'Slug',
            'description' => 'Description',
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
     * Gets query for [[Parent]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getParent()
    {
        return $this->hasOne(ServiceCategory::class, ['id' => 'parent_id']);
    }

    /**
     * Gets query for [[ServiceCategories]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getServiceCategories()
    {
        return $this->hasMany(ServiceCategory::class, ['parent_id' => 'id']);
    }

    /**
     * Gets query for [[Services]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getServices()
    {
        return $this->hasMany(Service::class, ['service_category_id' => 'id']);
    }

}
