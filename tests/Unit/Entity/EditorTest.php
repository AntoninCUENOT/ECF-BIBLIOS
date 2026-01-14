<?php

namespace App\Tests\Unit\Entity;

use App\Entity\Book;
use App\Entity\Editor;
use PHPUnit\Framework\TestCase;

class EditorTest extends TestCase
{
    public function testEditorGettersAndSetters(): void
    {
        $editor = new Editor();

        $editor->setName('Gallimard');
        $this->assertEquals('Gallimard', $editor->getName());
    }

    public function testEditorBooksCollectionInitialization(): void
    {
        $editor = new Editor();

        // Vérifie que la collection de livres est initialisée
        $this->assertCount(0, $editor->getBooks());
    }

    public function testEditorCanAddBook(): void
    {
        $editor = new Editor();
        $editor->setName('Test Publisher');

        $book = new Book();
        $book->setTitle('Test Book');

        $editor->addBook($book);

        $this->assertCount(1, $editor->getBooks());
        $this->assertTrue($editor->getBooks()->contains($book));

        // Vérifie que la relation bidirectionnelle est correcte
        $this->assertSame($editor, $book->getEditor());
    }

    public function testEditorCanRemoveBook(): void
    {
        $editor = new Editor();
        $book = new Book();
        $book->setTitle('Test Book');

        $editor->addBook($book);
        $this->assertCount(1, $editor->getBooks());

        $editor->removeBook($book);

        $this->assertCount(0, $editor->getBooks());
        $this->assertFalse($editor->getBooks()->contains($book));
    }

    public function testEditorDoesNotAddSameBookTwice(): void
    {
        $editor = new Editor();
        $book = new Book();
        $book->setTitle('Test Book');

        $editor->addBook($book);
        $editor->addBook($book); // Ajout du même livre

        // Le livre ne devrait être présent qu'une seule fois
        $this->assertCount(1, $editor->getBooks());
    }
}
