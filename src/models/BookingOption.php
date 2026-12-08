<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "booking_option".
 *
 * @property int $id
 * @property int $booking_id
 * @property int|null $booking_item_id
 * @property int $option_id
 * @property int $quantity
 * @property float $price
 * @property float $total
 * @property string|null $created_at
 *
 * @property Booking $booking
 * @property BookingItem $bookingItem
 * @property Option $option
 */
class BookingOption extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'booking_option';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['booking_item_id'], 'default', 'value' => null],
            [['quantity'], 'default', 'value' => 1],
            [['booking_id', 'option_id', 'price', 'total'], 'required'],
            [['booking_id', 'booking_item_id', 'option_id', 'quantity'], 'integer'],
            [['price', 'total'], 'number'],
            [['created_at'], 'safe'],
            [['booking_id'], 'exist', 'skipOnError' => true, 'targetClass' => Booking::class, 'targetAttribute' => ['booking_id' => 'id']],
            [['booking_item_id'], 'exist', 'skipOnError' => true, 'targetClass' => BookingItem::class, 'targetAttribute' => ['booking_item_id' => 'id']],
            [['option_id'], 'exist', 'skipOnError' => true, 'targetClass' => Option::class, 'targetAttribute' => ['option_id' => 'id']],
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
            'booking_item_id' => 'Booking Item ID',
            'option_id' => 'Option ID',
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
     * Gets query for [[BookingItem]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getBookingItem()
    {
        return $this->hasOne(BookingItem::class, ['id' => 'booking_item_id']);
    }

    /**
     * Gets query for [[Option]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getOption()
    {
        return $this->hasOne(Option::class, ['id' => 'option_id']);
    }

}
