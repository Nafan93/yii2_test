<?php

namespace app\models;

use yii\base\InvalidConfigException;
use yii\db\ActiveRecord;
use Yii;
use yii\db\Exception;
use yii\db\Query;

/**
 * Модель автора
 *
 * @property int $id
 * @property string $fio
 *
 * @property Subscriber[] $subscribers
 */
class Author extends ActiveRecord
{
    public static function tableName(): string
    {
        return 'author';
    }

    /**
     * Правила валидации атрибутов
     *
     * @return array
     */
    public function rules(): array
    {
        return [
            [['fio'], 'required'],
            [['fio'], 'string', 'max' => 255]
        ];
    }

    /**
     * Подписка на уведомления
     *
     * @param string $email Email подписчика
     * @throws Exception
     */
    public function subscribe(string $email, string $name = null): Subscriber
    {
        $subscriber = Subscriber::getOrCreateSubscriber($email, $name);

        $exists = (new Query())
            ->from('author_subscriber')
            ->where([
                'author_id' => $this->id,
                'subscriber_id' => $subscriber->id,
            ])
            ->exists();

        if (!$exists) {
            Yii::$app->db->createCommand()->insert('author_subscriber', [
                'author_id' => $this->id,
                'subscriber_id' => $subscriber->id,
            ])->execute();
        }

        return $subscriber;
    }

    /**
     * Связь с подписчиками
     * @throws InvalidConfigException
     */
    public function getSubscribers()
    {
        return $this->hasMany(Subscriber::class, ['id' => 'subscriber_id'])
            ->viaTable('author_subscriber', ['author_id' => 'id']);
    }
}
