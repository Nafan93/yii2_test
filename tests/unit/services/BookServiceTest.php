<?php

namespace unit\services;

use app\models\Author;
use app\models\Book;
use app\services\BookService;
use Codeception\Test\Unit;

class BookServiceTest extends Unit
{
    private BookService $service;

    protected function _before(): void
    {
        $this->service = new BookService();
    }

    public function testCreateBookWithOneAuthor()
    {
        $author = new Author(['fio' => 'Author1']);
        $author->save();

        $book = $this->service->create(
            ['title' => 'Book1', 'year' => 2025],
            [$author->id]
        );

        $this->assertNotNull($book->id, 'Book ID should be set');
        $this->assertCount(1, $book->authors, 'Book should have 1 author');
        $this->assertEquals('Author1', $book->authors[0]->fio);
    }

    public function testCreateBookWithMultipleAuthors()
    {
        $author1 = new Author(['fio' => 'Author1']); $author1->save();
        $author2 = new Author(['fio' => 'Author2']); $author2->save();

        $book = $this->service->create(
            ['title' => 'Book2', 'year' => 2025],
            [$author1->id, $author2->id]
        );

        $this->assertCount(2, $book->authors, 'Book should have 2 authors');
    }

    public function testUpdateBookAndAuthors()
    {
        $author1 = new Author(['fio' => 'Author1']); $author1->save();
        $author2 = new Author(['fio' => 'Author2']); $author2->save();

        $book = $this->service->create(['title' => 'Book3', 'year' => 2025], [$author1->id]);

        // обновляем книгу и добавляем второго автора
        $updated = $this->service->update($book->id, ['title' => 'Book3 Updated'], [$author1->id, $author2->id]);

        $this->assertEquals('Book3 Updated', $updated->title);
        $this->assertCount(2, $updated->authors);
    }

    public function testDeleteBook()
    {
        $author = new Author(['fio' => 'Author1']); $author->save();
        $book = $this->service->create(['title' => 'Book4', 'year' => 2025], [$author->id]);

        $id = $book->id;
        $this->service->delete($id);

        $deleted = Book::findOne($id);
        $this->assertNull($deleted, 'Book should be deleted');
    }

    public function testGetTopAuthorsByYear()
    {
        $author1 = new Author(['fio' => 'TopAuthor1']); $author1->save();
        $author2 = new Author(['fio' => 'TopAuthor2']); $author2->save();

        $this->service->create(['title' => 'B1', 'year' => 2025], [$author1->id]);
        $this->service->create(['title' => 'B2', 'year' => 2025], [$author1->id]);
        $this->service->create(['title' => 'B3', 'year' => 2025], [$author2->id]);

        $topAuthors = $this->service->getTopAuthorsByYear(2025);

        $this->assertNotEmpty($topAuthors);
        $this->assertEquals('TopAuthor1', $topAuthors[0]['fio']);
        $this->assertEquals(2, $topAuthors[0]['cnt']);
        $this->assertEquals('TopAuthor2', $topAuthors[1]['fio']);
        $this->assertEquals(1, $topAuthors[1]['cnt']);
    }
}
