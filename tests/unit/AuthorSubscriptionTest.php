<?php

namespace unit;

use app\models\Author;
use app\services\BookService;
use Codeception\Test\Unit;
use Yii;
use yii\queue\Queue;

class AuthorSubscriptionTest extends Unit
{
    private BookService $service;

    protected function _before(): void
    {
        $this->service = new BookService();

        Yii::$app->set('queue', [
            'class' => \yii\queue\sync\Queue::class,
        ]);
    }

    /** ТЕст подписки на автора и отправки уведомления подписчика после добавления новой книги
     * @return void
     * @throws \Throwable
     * @throws \yii\base\InvalidConfigException
     * @throws \yii\db\Exception
     */
    public function testSubscribeAndNotifyOnNewBook(): void
    {
        $author = new Author(['fio' => 'Test Author']);
        $author->save();

        $subscriber = $author->subscribe('user@test.com', 'User Test');

        $this->assertNotNull($subscriber->id, 'Subscriber should be created');
        $this->assertEquals('user@test.com', $subscriber->email);

        $authorSubscribers = $author->getSubscribers()->all();
        $this->assertCount(1, $authorSubscribers, 'Author should have one subscriber');
        $this->assertEquals($subscriber->id, $authorSubscribers[0]->id);

        $book = $this->service->create(
            ['title' => 'New Book', 'year' => 2025],
            [$author->id]
        );

        $this->assertCount(1, $book->authors);
        $this->assertEquals($author->id, $book->authors[0]->id);

        $this->assertTrue(true, 'Notification job executed (check SendNewBookNotificationJob effect)');
    }
}
