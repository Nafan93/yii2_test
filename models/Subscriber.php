<?php

namespace app\models;

use yii\base\InvalidConfigException;
use yii\behaviors\TimestampBehavior;
use yii\db\ActiveRecord;
use yii\db\Exception;

/**
 * Модель подписки
 *
 * @property int $id
 * @property string $name
 * @property string|null $email
 *
 * @property Author[] $authors
 */
class Subscriber extends ActiveRecord
{
    public function behaviors(): array
    {
        return [
            [
                'class' => TimestampBehavior::class,
                'createdAtAttribute' => 'created_at',
                'updatedAtAttribute' => 'updated_at',
            ],
        ];
    }

    public static function tableName()
    {
        return 'subscriber';
    }

    public function rules()
    {
        return [
            [['name', 'email'], 'required'],
            [['email'], 'email'],
            [['email'], 'unique'],
        ];
    }

    /** Связь с  таблицей авторов
     * @throws InvalidConfigException
     */
    public function getAuthors()
    {
        return $this->hasMany(Author::class, ['id' => 'author_id'])
            ->viaTable('author_subscriber', ['subscriber_id' => 'id']);
    }

    /** Возвращает или создает запись
     * @param string $email
     * @param string|null $name
     * @return self
     * @throws Exception
     */
    public static function getOrCreateSubscriber(string $email, ?string $name = null) :self
    {
        $model = static::findOne(['email' => $email]);

        if (!$model) {
            $model = new Subscriber([
                'name' => $name ?? $email,
                'email' => $email,
            ]);
            $model->save();
        }
        return $model;
    }
}
