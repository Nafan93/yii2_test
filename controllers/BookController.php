<?php

namespace app\controllers;

use app\models\Book;
use app\services\BookService;
use Yii;
use yii\filters\AccessControl;
use yii\web\Controller;
use yii\web\NotFoundHttpException;

/**
 * Контроллер для управления книгами.
 */
class BookController extends Controller
{
    /**
     * Настройка правил доступа
     * @return array
     */
    public function behaviors(): array
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'allow' => true,
                        'actions' => ['index', 'view', 'top-authors'],
                        'roles' => ['?'],
                    ],
                    [
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                ],
            ],
        ];
    }

    /**
     * Список всех книг
     * @return Book[]
     */
    public function actionIndex(): array
    {
        return Book::find()->with('authors')->all();
    }

    /**
     * Просмотр одной книги
     * @param int $id ID книги
     * @return Book
     * @throws NotFoundHttpException
     */
    public function actionView(int $id): Book
    {
        $book = Book::find()->with('authors')->where(['id' => $id])->one();
        if (!$book) {
            throw new NotFoundHttpException('Book not found');
        }
        return $book;
    }

    /**
     * Создание новой книги
     * @return Book
     * @throws \Throwable
     */
    public function actionCreate(): Book
    {
        return $this->makeService()->create(
            Yii::$app->request->post('book', []),
            Yii::$app->request->post('authors', [])
        );
    }

    /**
     * Обновление существующей книги
     * @param int $id
     * @return Book
     * @throws \Throwable
     */
    public function actionUpdate(int $id): Book
    {
        return $this->makeService()->update(
            $id,
            Yii::$app->request->post('book', []),
            Yii::$app->request->post('authors', [])
        );
    }

    /**
     * Удаление книги
     * @param int $id
     * @return array
     * @throws \DomainException
     */
    public function actionDelete(int $id): array
    {
        $this->makeService()->delete($id);
        return ['success' => true];
    }

    /**
     * Получение ТОП 10 авторов по количеству книг за указанный год
     * @param int $year
     * @return array
     */
    public function actionTopAuthors(int $year): array
    {
        return $this->makeService()->getTopAuthorsByYear($year);
    }

    /**
     * Создание экземпляра сервиса
     * @return BookService
     */
    private function makeService(): BookService
    {
        return new BookService();
    }
}
