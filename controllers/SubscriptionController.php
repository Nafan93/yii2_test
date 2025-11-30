<?php

namespace app\controllers;

use app\models\Author;
use yii\db\Exception;
use yii\web\Controller;
use yii\web\NotFoundHttpException;

/**
 * Контроллер управления подписками на авторов книг
 */
class SubscriptionController extends Controller
{
    /** Подписка на автора
     * @throws Exception
     * @throws NotFoundHttpException
     */
    public function actionAuthorSubscribe(int $authorId, string $email) :array
    {
        $author = Author::findOne($authorId);
        if (!$author) {
            throw new NotFoundHttpException('Author not found');
        }

        $author->subscribe($email);

        return ['success' => true];
    }
}