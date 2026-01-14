<?php

namespace App\Tests\Unit\Entity;

use App\Entity\Author;
use App\Entity\Book;
use App\Entity\Editor;
use App\Entity\User;
use App\Enum\BookStatus;
use PHPUnit\Framework\TestCase;

class BookTest extends TestCase
{
    public function testBookGettersAndSetters(): void
    {
        $book = new Book();

        $book->setTitle('Test Book');
        $this->assertEquals('Test Book', $book->getTitle());

        $book->setIsbn('978-3-16-148410-0');
        $this->assertEquals('978-3-16-148410-0', $book->getIsbn());

        $book->setCover('https://example.com/cover.jpg');
        $this->assertEquals('https://example.com/cover.jpg', $book->getCover());

        $date = new \DateTimeImmutable('2024-01-01');
        $book->setEditedAt($date);
        $this->assertEquals($date, $book->getEditedAt());

        $book->setPlot('This is a test plot description');
        $this->assertEquals('This is a test plot description', $book->getPlot());

        $book->setPageNumber(300);
        $this->assertEquals(300, $book->getPageNumber());

        $book->setStatus(BookStatus::Available);
        $this->assertEquals(BookStatus::Available, $book->getStatus());
    }

    public function testBookAuthorsCollection(): void
    {
        $book = new Book();

        // Vérifie que la collection est vide par défaut
        $this->assertCount(0, $book->getAuthors());

        // Ajoute un auteur
        $author = new Author();
        $author->setName('Test Author');
        $book->addAuthor($author);

        $this->assertCount(1, $book->getAuthors());
        $this->assertTrue($book->getAuthors()->contains($author));
    }

    public function testBookEditorAssociation(): void
    {
        $book = new Book();
        $editor = new Editor();
        $editor->setName('Test Publisher');

        $book->setEditor($editor);

        $this->assertSame($editor, $book->getEditor());
        $this->assertEquals('Test Publisher', $book->getEditor()->getName());
    }

    public function testBookCommentsCollectionInitialization(): void
    {
        $book = new Book();

        // Vérifie que la collection de commentaires est initialisée
        $this->assertCount(0, $book->getComments());
    }

    public function testBookCreatedByUser(): void
    {
        $book = new Book();
        $user = new User();
        $user->setEmail('test@example.com');

        $book->setCreatedBy($user);

        $this->assertSame($user, $book->getCreatedBy());
    }
}
