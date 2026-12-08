<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "bookable_object".
 *
 * @property int $id
 * @property string $name
 * @property string $type
 * @property string|null $address
 * @property string|null $description
 * @property int $is_active
 * @property int $sort_order
 * @property string|null $created_at
 * @property string|null $updated_at
 *
 * @property BookableModel[] $bookableModels
 * @property Booking[] $bookings
 * @property Building[] $buildings
 * @property Category[] $categories
 * @property Client[] $clients
 * @property Option[] $options
 * @property PageCategory[] $pageCategories
 * @property Page[] $pages
 * @property Promotion[] $promotions
 * @property Publication[] $publications
 * @property Season[] $seasons
 * @property ServiceCategory[] $serviceCategories
 * @property Service[] $services
 */
class BookableObject extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'bookable_object';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['address', 'description'], 'default', 'value' => null],
            [['type'], 'default', 'value' => 'hotel'],
            [['is_active'], 'default', 'value' => 1],
            [['sort_order'], 'default', 'value' => 0],
            [['name'], 'required'],
            [['address', 'description'], 'string'],
            [['is_active', 'sort_order'], 'integer'],
            [['created_at', 'updated_at'], 'safe'],
            [['name'], 'string', 'max' => 255],
            [['type'], 'string', 'max' => 30],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'name' => 'Name',
            'type' => 'Type',
            'address' => 'Address',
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
        return $this->hasMany(BookableModel::class, ['object_id' => 'id']);
    }

    /**
     * Gets query for [[Bookings]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getBookings()
    {
        return $this->hasMany(Booking::class, ['object_id' => 'id']);
    }

    /**
     * Gets query for [[Buildings]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getBuildings()
    {
        return $this->hasMany(Building::class, ['object_id' => 'id']);
    }

    /**
     * Gets query for [[Categories]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCategories()
    {
        return $this->hasMany(Category::class, ['object_id' => 'id']);
    }

    /**
     * Gets query for [[Clients]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getClients()
    {
        return $this->hasMany(Client::class, ['object_id' => 'id']);
    }

    /**
     * Gets query for [[Options]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getOptions()
    {
        return $this->hasMany(Option::class, ['object_id' => 'id']);
    }

    /**
     * Gets query for [[PageCategories]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPageCategories()
    {
        return $this->hasMany(PageCategory::class, ['object_id' => 'id']);
    }

    /**
     * Gets query for [[Pages]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPages()
    {
        return $this->hasMany(Page::class, ['object_id' => 'id']);
    }

    /**
     * Gets query for [[Promotions]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPromotions()
    {
        return $this->hasMany(Promotion::class, ['object_id' => 'id']);
    }

    /**
     * Gets query for [[Publications]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPublications()
    {
        return $this->hasMany(Publication::class, ['object_id' => 'id']);
    }

    /**
     * Gets query for [[Seasons]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getSeasons()
    {
        return $this->hasMany(Season::class, ['object_id' => 'id']);
    }

    /**
     * Gets query for [[ServiceCategories]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getServiceCategories()
    {
        return $this->hasMany(ServiceCategory::class, ['object_id' => 'id']);
    }

    /**
     * Gets query for [[Services]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getServices()
    {
        return $this->hasMany(Service::class, ['object_id' => 'id']);
    }

}
