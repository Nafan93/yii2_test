<?php

namespace tests\unit\models;

use app\jobs\SendNewBookNotificationJob;
use app\models\Author;
use app\models\Subscriber;
use Codeception\Test\Unit;
use yii\queue\Queue;

class AuthorTest extends Unit
{
    protected function _before()
    {
        $db = \Yii::$app->db;

        $db->createCommand()->delete('book_author')->execute();
        $db->createCommand()->delete('author_subscriber')->execute();

        $db->createCommand()->delete('subscriber')->execute();
        $db->createCommand()->delete('author')->execute();
    }

    public function testCreateAuthor()
    {
        $author = new Author(['fio' => 'Test Author']);
        $this->assertTrue($author->save());
        $this->assertNotNull($author->id);
    }

    public function testValidation()
    {
        $author = new Author();
        $this->assertFalse($author->validate());

        $author->fio = 'Valid Name';
        $this->assertTrue($author->validate());
    }
}
