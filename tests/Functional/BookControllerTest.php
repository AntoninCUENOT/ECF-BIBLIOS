<?php

namespace App\Tests\Functional;

use App\Factory\AuthorFactory;
use App\Factory\BookFactory;
use App\Factory\EditorFactory;
use App\Factory\UserFactory;
use App\Repository\AuthorRepository;
use App\Repository\BookRepository;
use App\Repository\EditorRepository;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Zenstruck\Foundry\Test\ResetDatabase;

class BookControllerTest extends WebTestCase
{
    use ResetDatabase;

    public function testPublicBookListPageReturns200(): void
    {
        $client = static::createClient();

        // Créer quelques livres pour le test
        EditorFactory::createOne();
        AuthorFactory::createOne();
        BookFactory::createOne();

        $client->request('GET', '/book');

        $this->assertResponseIsSuccessful();
        $this->assertResponseStatusCodeSame(200);
    }

    public function testAdminAccessWithoutAuthenticationRedirectsToLogin(): void
    {
        $client = static::createClient();

        $client->request('GET', '/admin');

        // Vérifie la redirection vers la page de connexion
        $this->assertResponseRedirects('/login');
    }

    public function testAdminAccessWithAdminUserIsAuthorized(): void
    {
        $client = static::createClient();

        // Créer un utilisateur admin
        $admin = UserFactory::createOne([
            'email' => 'admin@example.com',
            'roles' => ['ROLE_ADMIN'],
        ]);

        // Authentifier l'utilisateur
        $client->loginUser($admin->object());

        $client->request('GET', '/admin');

        // Vérifie que l'accès est autorisé (pas de redirection vers login)
        $this->assertResponseIsSuccessful();
    }

    public function testDatabaseContainsBooks(): void
    {
        $client = static::createClient();

        // Créer des données via les factories
        EditorFactory::createOne();
        AuthorFactory::createOne();
        BookFactory::createOne(['title' => 'Test Book']);

        // Récupérer le repository
        $bookRepository = $client->getContainer()->get(BookRepository::class);

        // Vérifier qu'au moins un livre existe
        $books = $bookRepository->findAll();
        $this->assertGreaterThanOrEqual(1, count($books));

        // Vérifier que notre livre de test existe
        $testBook = $bookRepository->findOneBy(['title' => 'Test Book']);
        $this->assertNotNull($testBook);
        $this->assertEquals('Test Book', $testBook->getTitle());
    }

    public function testDatabaseContainsAuthors(): void
    {
        $client = static::createClient();

        // Créer un auteur
        AuthorFactory::createOne(['name' => 'Test Author Name']);

        $authorRepository = $client->getContainer()->get(AuthorRepository::class);

        $authors = $authorRepository->findAll();
        $this->assertGreaterThanOrEqual(1, count($authors));

        $testAuthor = $authorRepository->findOneBy(['name' => 'Test Author Name']);
        $this->assertNotNull($testAuthor);
        $this->assertEquals('Test Author Name', $testAuthor->getName());
    }

    public function testDatabaseContainsEditors(): void
    {
        $client = static::createClient();

        // Créer un éditeur
        EditorFactory::createOne(['name' => 'Test Publisher']);

        $editorRepository = $client->getContainer()->get(EditorRepository::class);

        $editors = $editorRepository->findAll();
        $this->assertGreaterThanOrEqual(1, count($editors));

        $testEditor = $editorRepository->findOneBy(['name' => 'Test Publisher']);
        $this->assertNotNull($testEditor);
        $this->assertEquals('Test Publisher', $testEditor->getName());
    }

    public function testAdminBookCreatePageRequiresAuthentication(): void
    {
        $client = static::createClient();

        $client->request('GET', '/admin/book/new');

        $this->assertResponseRedirects('/login');
    }

    public function testBookShowPageIsAccessible(): void
    {
        $client = static::createClient();

        EditorFactory::createOne();
        AuthorFactory::createOne();
        $book = BookFactory::createOne();

        $client->request('GET', '/book/' . $book->getId());

        $this->assertResponseIsSuccessful();
    }
}
