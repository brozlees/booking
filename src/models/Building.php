<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "building".
 *
 * @property int $id
 * @property int $object_id
 * @property string $name
 * @property string|null $description
 * @property int $is_active
 * @property int $sort_order
 * @property string|null $created_at
 * @property string|null $updated_at
 *
 * @property BookableModel[] $bookableModels
 * @property BookableObject $object
 */
class Building extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'building';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['description'], 'default', 'value' => null],
            [['is_active'], 'default', 'value' => 1],
            [['sort_order'], 'default', 'value' => 0],
            [['object_id', 'name'], 'required'],
            [['object_id', 'is_active', 'sort_order'], 'integer'],
            [['description'], 'string'],
            [['created_at', 'updated_at'], 'safe'],
            [['name'], 'string', 'max' => 255],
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
            'is_active' => 'Is Active',
            'sort_order' => 'Sort Order',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    /**
     * Gets query for [[BookableModels]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getBookableModels()
    {
        return $this->hasMany(BookableModel::class, ['building_id' => 'id']);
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
