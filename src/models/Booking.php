<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "booking".
 *
 * @property int $id
 * @property int $object_id
 * @property int $client_id
 * @property int|null $user_id
 * @property string $number
 * @property string $type
 * @property string $status
 * @property string|null $date_from
 * @property string|null $date_to
 * @property float $total_price
 * @property float $options_price
 * @property float $discount
 * @property float $paid_amount
 * @property string $currency
 * @property string $source
 * @property string|null $comment
 * @property string|null $expires_at
 * @property string|null $confirmed_at
 * @property string|null $cancelled_at
 * @property string|null $created_at
 * @property string|null $updated_at
 *
 * @property BookingItem[] $bookingItems
 * @property BookingOption[] $bookingOptions
 * @property Client $client
 * @property BookableObject $object
 * @property User $user
 */
class Booking extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'booking';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['user_id', 'date_from', 'date_to', 'comment', 'expires_at', 'confirmed_at', 'cancelled_at'], 'default', 'value' => null],
            [['type'], 'default', 'value' => 'room'],
            [['status'], 'default', 'value' => 'draft'],
            [['paid_amount'], 'default', 'value' => 0.00],
            [['currency'], 'default', 'value' => 'RUB'],
            [['source'], 'default', 'value' => 'website'],
            [['object_id', 'client_id', 'number'], 'required'],
            [['object_id', 'client_id', 'user_id'], 'integer'],
            [['date_from', 'date_to', 'expires_at', 'confirmed_at', 'cancelled_at', 'created_at', 'updated_at'], 'safe'],
            [['total_price', 'options_price', 'discount', 'paid_amount'], 'number'],
            [['comment'], 'string'],
            [['number'], 'string', 'max' => 50],
            [['type', 'status', 'source'], 'string', 'max' => 30],
            [['currency'], 'string', 'max' => 3],
            [['number'], 'unique'],
            [['client_id'], 'exist', 'skipOnError' => true, 'targetClass' => Client::class, 'targetAttribute' => ['client_id' => 'id']],
            [['object_id'], 'exist', 'skipOnError' => true, 'targetClass' => BookableObject::class, 'targetAttribute' => ['object_id' => 'id']],
            [['user_id'], 'exist', 'skipOnError' => true, 'targetClass' => User::class, 'targetAttribute' => ['user_id' => 'id']],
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
            'client_id' => 'Client ID',
            'user_id' => 'User ID',
            'number' => 'Number',
            'type' => 'Type',
            'status' => 'Status',
            'date_from' => 'Date From',
            'date_to' => 'Date To',
            'total_price' => 'Total Price',
            'options_price' => 'Options Price',
            'discount' => 'Discount',
            'paid_amount' => 'Paid Amount',
            'currency' => 'Currency',
            'source' => 'Source',
            'comment' => 'Comment',
            'expires_at' => 'Expires At',
            'confirmed_at' => 'Confirmed At',
            'cancelled_at' => 'Cancelled At',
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
        return $this->hasMany(BookingItem::class, ['booking_id' => 'id']);
    }

    /**
     * Gets query for [[BookingOptions]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getBookingOptions()
    {
        return $this->hasMany(BookingOption::class, ['booking_id' => 'id']);
    }

    /**
     * Gets query for [[Client]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getClient()
    {
        return $this->hasOne(Client::class, ['id' => 'client_id']);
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
     * Gets query for [[User]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getUser()
    {
        return $this->hasOne(User::class, ['id' => 'user_id']);
    }

}
