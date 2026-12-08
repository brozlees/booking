<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "booking_item".
 *
 * @property int $id
 * @property int $booking_id
 * @property int $model_id
 * @property string $date_from
 * @property string|null $date_to
 * @property string|null $time_from
 * @property string|null $time_to
 * @property int $quantity
 * @property float $price
 * @property float $total
 * @property string|null $created_at
 *
 * @property Booking $booking
 * @property BookingOption[] $bookingOptions
 * @property BookableModel $model
 */
class BookingItem extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'booking_item';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['date_to', 'time_from', 'time_to'], 'default', 'value' => null],
            [['quantity'], 'default', 'value' => 1],
            [['booking_id', 'model_id', 'date_from', 'price', 'total'], 'required'],
            [['booking_id', 'model_id', 'quantity'], 'integer'],
            [['date_from', 'date_to', 'time_from', 'time_to', 'created_at'], 'safe'],
            [['price', 'total'], 'number'],
            [['booking_id'], 'exist', 'skipOnError' => true, 'targetClass' => Booking::class, 'targetAttribute' => ['booking_id' => 'id']],
            [['model_id'], 'exist', 'skipOnError' => true, 'targetClass' => BookableModel::class, 'targetAttribute' => ['model_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'booking_id' => 'Booking ID',
            'model_id' => 'Model ID',
            'date_from' => 'Date From',
            'date_to' => 'Date To',
            'time_from' => 'Time From',
            'time_to' => 'Time To',
            'quantity' => 'Quantity',
            'price' => 'Price',
            'total' => 'Total',
            'created_at' => 'Created At',
        ];
    }

    /**
     * Gets query for [[Booking]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getBooking()
    {
        return $this->hasOne(Booking::class, ['id' => 'booking_id']);
    }

    /**
     * Gets query for [[BookingOptions]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getBookingOptions()
    {
        return $this->hasMany(BookingOption::class, ['booking_item_id' => 'id']);
    }

    /**
     * Gets query for [[Model]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getModel()
    {
        return $this->hasOne(BookableModel::class, ['id' => 'model_id']);
    }

}
