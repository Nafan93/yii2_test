<?php

namespace app\jobs;

use yii\base\BaseObject;
use yii\queue\JobInterface;

/**
 * Отправка уведомления о новой книге подписчику
 */
class SendNewBookNotificationJob extends BaseObject implements JobInterface
{
    public int $authorId;
    public string $email;

    public function execute($queue)
    {
        // TODO: implement notifications via https://smspilot.ru/

    }
}
