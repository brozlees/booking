<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "page".
 *
 * @property int $id
 * @property int|null $object_id
 * @property string $type
 * @property int|null $page_category_id
 * @property int|null $parent_id
 * @property string $title
 * @property string $slug
 * @property string|null $excerpt
 * @property string|null $content
 * @property string|null $cover
 * @property string|null $meta_title
 * @property string|null $meta_description
 * @property string|null $meta_keywords
 * @property int $is_published
 * @property int $sort_order
 * @property string|null $published_at
 * @property string|null $created_at
 * @property string|null $updated_at
 *
 * @property BookableObject $object
 * @property PageCategory $pageCategory
 * @property Page[] $pages
 * @property Page $parent
 * @property Publication[] $publications
 */
class Page extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'page';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['object_id', 'page_category_id', 'parent_id', 'excerpt', 'content', 'cover', 'meta_title', 'meta_description', 'meta_keywords', 'published_at'], 'default', 'value' => null],
            [['type'], 'default', 'value' => 'static'],
            [['is_published'], 'default', 'value' => 1],
            [['sort_order'], 'default', 'value' => 0],
            [['object_id', 'page_category_id', 'parent_id', 'is_published', 'sort_order'], 'integer'],
            [['title', 'slug'], 'required'],
            [['excerpt', 'content'], 'string'],
            [['published_at', 'created_at', 'updated_at'], 'safe'],
            [['type'], 'string', 'max' => 50],
            [['title', 'slug', 'meta_title'], 'string', 'max' => 255],
            [['cover', 'meta_description', 'meta_keywords'], 'string', 'max' => 500],
            [['object_id', 'slug'], 'unique', 'targetAttribute' => ['object_id', 'slug']],
            [['page_category_id'], 'exist', 'skipOnError' => true, 'targetClass' => PageCategory::class, 'targetAttribute' => ['page_category_id' => 'id']],
            [['object_id'], 'exist', 'skipOnError' => true, 'targetClass' => BookableObject::class, 'targetAttribute' => ['object_id' => 'id']],
            [['parent_id'], 'exist', 'skipOnError' => true, 'targetClass' => Page::class, 'targetAttribute' => ['parent_id' => 'id']],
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
            'type' => 'Type',
            'page_category_id' => 'Page Category ID',
            'parent_id' => 'Parent ID',
            'title' => 'Title',
            'slug' => 'Slug',
            'excerpt' => 'Excerpt',
            'content' => 'Content',
            'cover' => 'Cover',
            'meta_title' => 'Meta Title',
            'meta_description' => 'Meta Description',
            'meta_keywords' => 'Meta Keywords',
            'is_published' => 'Is Published',
            'sort_order' => 'Sort Order',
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
     * Gets query for [[PageCategory]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPageCategory()
    {
        return $this->hasOne(PageCategory::class, ['id' => 'page_category_id']);
    }

    /**
     * Gets query for [[Pages]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPages()
    {
        return $this->hasMany(Page::class, ['parent_id' => 'id']);
    }

    /**
     * Gets query for [[Parent]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getParent()
    {
        return $this->hasOne(Page::class, ['id' => 'parent_id']);
    }

    /**
     * Gets query for [[Publications]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPublications()
    {
        return $this->hasMany(Publication::class, ['page_id' => 'id']);
    }

}
