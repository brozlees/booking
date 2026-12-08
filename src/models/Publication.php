<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "publication".
 *
 * @property int $id
 * @property int|null $object_id
 * @property int|null $page_id
 * @property int|null $page_category_id
 * @property string $title
 * @property string $slug
 * @property string|null $excerpt
 * @property string|null $content
 * @property string|null $cover
 * @property string|null $meta_title
 * @property string|null $meta_description
 * @property int $views
 * @property int $is_published
 * @property string|null $published_at
 * @property string|null $created_at
 * @property string|null $updated_at
 *
 * @property BookableObject $object
 * @property Page $page
 * @property PageCategory $pageCategory
 */
class Publication extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'publication';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['object_id', 'page_id', 'page_category_id', 'excerpt', 'content', 'cover', 'meta_title', 'meta_description', 'published_at'], 'default', 'value' => null],
            [['views'], 'default', 'value' => 0],
            [['is_published'], 'default', 'value' => 1],
            [['object_id', 'page_id', 'page_category_id', 'views', 'is_published'], 'integer'],
            [['title', 'slug'], 'required'],
            [['excerpt', 'content'], 'string'],
            [['published_at', 'created_at', 'updated_at'], 'safe'],
            [['title', 'slug', 'meta_title'], 'string', 'max' => 255],
            [['cover', 'meta_description'], 'string', 'max' => 500],
            [['object_id', 'slug'], 'unique', 'targetAttribute' => ['object_id', 'slug']],
            [['page_category_id'], 'exist', 'skipOnError' => true, 'targetClass' => PageCategory::class, 'targetAttribute' => ['page_category_id' => 'id']],
            [['object_id'], 'exist', 'skipOnError' => true, 'targetClass' => BookableObject::class, 'targetAttribute' => ['object_id' => 'id']],
            [['page_id'], 'exist', 'skipOnError' => true, 'targetClass' => Page::class, 'targetAttribute' => ['page_id' => 'id']],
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
            'page_id' => 'Page ID',
            'page_category_id' => 'Page Category ID',
            'title' => 'Title',
            'slug' => 'Slug',
            'excerpt' => 'Excerpt',
            'content' => 'Content',
            'cover' => 'Cover',
            'meta_title' => 'Meta Title',
            'meta_description' => 'Meta Description',
            'views' => 'Views',
            'is_published' => 'Is Published',
            'published_at' => 'Published At',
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
     * Gets query for [[Page]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPage()
    {
        return $this->hasOne(Page::class, ['id' => 'page_id']);
    }

    /**
     * Gets query for [[PageCategory]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPageCategory()
    {
        return $this->hasOne(PageCategory::class, ['id' => 'page_category_id']);
    }

}
