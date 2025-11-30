<?php

namespace app\services;

use app\jobs\SendNewBookNotificationJob;
use app\models\Author;
use app\models\Book;
use DomainException;
use Throwable;
use Yii;
use yii\db\Exception;
use yii\db\StaleObjectException;

/**
 * Сервис для работы с книгами и авторами
 *
 * Включает CRUD операции и получение ТОП авторов.
 */
class BookService
{
    /**
     * Создает книгу с привязкой авторов
     *
     * @param array $data Данные книги
     * @param int[] $authorIds Массив ID авторов
     * @return Book
     * @throws Throwable
     * @throws Exception
     */
    public function create(array $data, array $authorIds): Book
    {
        $transaction = Yii::$app->db->beginTransaction();
        try {
            $book = new Book();
            $book->attributes = $data;
            $book->save();

            $this->syncAuthors($book->id, $authorIds);

            $transaction->commit();
        } catch (Throwable $e) {
            $transaction->rollBack();
            throw $e;
        }

        $this->notifyAuthorSubscribers($authorIds);

        return $book;
    }

    /** Отправка уведомлений подпискам о добавлении новой книги
     * @param array $authorIds
     * @return void
     */
    private function notifyAuthorSubscribers(array $authorIds): void
    {
        $authors = Author::find()
            ->where(['id' => $authorIds])
            ->with('subscribers')
            ->all();

        foreach ($authors as $author) {
            foreach ($author->subscribers as $subscriber) {
                Yii::$app->queue->push(new SendNewBookNotificationJob([
                    'authorId' => $author->id,
                    'email'     => $subscriber->email,
                ]));
            }
        }
    }

    /**
     * Обновляет книгу и привязку авторов
     *
     * @param int $id ID книги
     * @param array $data Данные книги
     * @param int[] $authorIds Массив ID авторов
     * @return Book
     * @throws DomainException
     * @throws Throwable
     */
    public function update(int $id, array $data, array $authorIds): Book
    {
        $transaction = Yii::$app->db->beginTransaction();
        try {
            $book = Book::findOne($id);
            if (!$book) {
                throw new DomainException('Book not found');
            }

            $book->attributes = $data;
            $book->save();

            $this->syncAuthors($book->id, $authorIds);

            $transaction->commit();
            return $book;
        } catch (Throwable $e) {
            $transaction->rollBack();
            throw $e;
        }
    }

    /**
     * Удаляет книгу
     *
     * @param int $id ID книги
     * @throws Throwable
     * @throws StaleObjectException
     */
    public function delete(int $id): void
    {
        $book = Book::findOne($id);
        if (!$book) {
            throw new DomainException('Book not found');
        }
        $book->delete();
    }

    /**
     * Получает ТОП 10 авторов по количеству книг за указанный год
     *
     * @param int $year
     * @return array
     */
    public function getTopAuthorsByYear(int $year): array
    {
        return (new \yii\db\Query())
            ->select(['author.fio', 'COUNT(book.id) AS cnt'])
            ->from('author')
            ->innerJoin('book_author', 'author.id = book_author.author_id')
            ->innerJoin('book', 'book.id = book_author.book_id')
            ->where(['book.year' => $year])
            ->groupBy('author.id')
            ->orderBy(['cnt' => SORT_DESC])
            ->limit(10)
            ->all();
    }

    /**
     * Синхронизирует связь книги и авторов
     *
     * @param int $bookId
     * @param int[] $authorIds
     * @throws Exception
     */
    private function syncAuthors(int $bookId, array $authorIds): void
    {
        Yii::$app->db->createCommand()->delete('book_author', ['book_id' => $bookId])->execute();

        foreach ($authorIds as $authorId) {
            Yii::$app->db->createCommand()->insert('book_author', [
                'book_id' => $bookId,
                'author_id' => $authorId,
            ])->execute();
        }
    }
}
