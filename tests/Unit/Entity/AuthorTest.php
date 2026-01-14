<?php

namespace App\Tests\Unit\Entity;

use App\Entity\Author;
use App\Entity\Book;
use PHPUnit\Framework\TestCase;

class AuthorTest extends TestCase
{
    public function testAuthorGettersAndSetters(): void
    {
        $author = new Author();

        $author->setName('Victor Hugo');
        $this->assertEquals('Victor Hugo', $author->getName());

        $dateOfBirth = new \DateTimeImmutable('1802-02-26');
        $author->setDateOfBirth($dateOfBirth);
        $this->assertEquals($dateOfBirth, $author->getDateOfBirth());

        $dateOfDeath = new \DateTimeImmutable('1885-05-22');
        $author->setDateOfDeath($dateOfDeath);
        $this->assertEquals($dateOfDeath, $author->getDateOfDeath());

        $author->setNationality('French');
        $this->assertEquals('French', $author->getNationality());
    }

    public function testAuthorDateOfDeathCanBeNull(): void
    {
        $author = new Author();
        $author->setDateOfBirth(new \DateTimeImmutable('1980-01-01'));

        // La date de décès peut être null pour un auteur vivant
        $this->assertNull($author->getDateOfDeath());
    }

    public function testAuthorBooksCollectionInitialization(): void
    {
        $author = new Author();

        // Vérifie que la collection de livres est initialisée
        $this->assertCount(0, $author->getBooks());
    }

    public function testAuthorCanAddAndRemoveBooks(): void
    {
        $author = new Author();
        $book = new Book();
        $book->setTitle('Les Misérables');

        $author->addBook($book);

        $this->assertCount(1, $author->getBooks());
        $this->assertTrue($author->getBooks()->contains($book));

        $author->removeBook($book);

        $this->assertCount(0, $author->getBooks());
        $this->assertFalse($author->getBooks()->contains($book));
    }

    public function testAuthorNationalityCanBeNull(): void
    {
        $author = new Author();
        $author->setName('Anonymous Author');

        // La nationalité peut être null
        $this->assertNull($author->getNationality());
    }
}
