<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "client".
 *
 * @property int $id
 * @property int|null $object_id
 * @property int|null $user_id
 * @property string $first_name
 * @property string|null $last_name
 * @property string|null $middle_name
 * @property string|null $email
 * @property string $phone
 * @property string|null $birth_date
 * @property string|null $passport
 * @property string|null $notes
 * @property int $is_active
 * @property string|null $created_at
 * @property string|null $updated_at
 *
 * @property Booking[] $bookings
 * @property BookableObject $object
 * @property User $user
 */
class Client extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'client';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['object_id', 'user_id', 'last_name', 'middle_name', 'email', 'birth_date', 'passport', 'notes'], 'default', 'value' => null],
            [['is_active'], 'default', 'value' => 1],
            [['object_id', 'user_id', 'is_active'], 'integer'],
            [['first_name', 'phone'], 'required'],
            [['birth_date', 'created_at', 'updated_at'], 'safe'],
            [['notes'], 'string'],
            [['first_name', 'last_name', 'middle_name'], 'string', 'max' => 100],
            [['email'], 'string', 'max' => 255],
            [['phone'], 'string', 'max' => 30],
            [['passport'], 'string', 'max' => 50],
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
            'user_id' => 'User ID',
            'first_name' => 'First Name',
            'last_name' => 'Last Name',
            'middle_name' => 'Middle Name',
            'email' => 'Email',
            'phone' => 'Phone',
            'birth_date' => 'Birth Date',
            'passport' => 'Passport',
            'notes' => 'Notes',
            'is_active' => 'Is Active',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    /**
     * Gets query for [[Bookings]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getBookings()
    {
        return $this->hasMany(Booking::class, ['client_id' => 'id']);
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
