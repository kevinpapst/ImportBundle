<?php

/*
 * This file is part of the "Import bundle" for Kimai.
 * All rights reserved by Kevin Papst (www.kevinpapst.de).
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace KimaiPlugin\ImportBundle\Tests\Controller;

use App\DataFixtures\UserFixtures;
use App\Entity\Customer;
use App\Entity\User;
use App\Tests\Plugin\PluginControllerBaseTestCase;
use KimaiPlugin\ImportBundle\Controller\ImportController;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

#[CoversClass(ImportController::class)]
#[Group('integration')]
class ImportControllerTest extends PluginControllerBaseTestCase
{
    /**
     * @return iterable<array{0: string}>
     */
    public static function getFormUrls(): iterable
    {
        yield ['/importer/'];
        yield ['/importer/timesheet'];
        yield ['/importer/customer'];
        yield ['/importer/project'];
        yield ['/importer/grandtotal'];
        yield ['/importer/clockify'];
        yield ['/importer/toggl'];
    }

    /**
     * @return iterable<array{0: string, 1: string}>
     */
    public static function getExampleUrls(): iterable
    {
        yield ['/importer/example/customer-csv', 'customer.csv'];
        yield ['/importer/example/project-csv', 'project.csv'];
        yield ['/importer/example/timesheet-csv', 'timesheet.csv'];
        yield ['/importer/example/timesheet-json', 'timesheet.json'];
        yield ['/importer/example/grandtotal', 'grandtotal.csv'];
        yield ['/importer/example/clockify', 'clockify.csv'];
        yield ['/importer/example/toggl', 'toggl.csv'];
    }

    /**
     * @return iterable<array{0: string}>
     */
    public static function getUrls(): iterable
    {
        yield from self::getFormUrls();
        foreach (self::getExampleUrls() as $example) {
            yield [$example[0]];
        }
    }

    #[DataProvider('getUrls')]
    public function testIsSecure(string $url): void
    {
        $this->assertUrlIsSecured($url);
    }

    #[DataProvider('getUrls')]
    public function testIsSecureForRole(string $url): void
    {
        $this->assertUrlIsSecuredForRole(User::ROLE_ADMIN, $url);
    }

    #[DataProvider('getFormUrls')]
    public function testRequiresFullAuthentication(string $url): void
    {
        $client = $this->getClientWithRememberedSession(UserFixtures::USERNAME_SUPER_ADMIN);
        $this->assertPageRequiresFullAuthentication($client, $url);
    }

    #[DataProvider('getFormUrls')]
    public function testForms(string $url): void
    {
        $client = $this->getClientForAuthenticatedUser(User::ROLE_SUPER_ADMIN);
        $this->assertAccessIsGranted($client, $url);

        self::assertCount(1, $client->getCrawler()->filter('form input[type=file]'));
    }

    #[DataProvider('getExampleUrls')]
    public function testExampleFiles(string $url, string $filename): void
    {
        $client = $this->getClientForAuthenticatedUser(User::ROLE_SUPER_ADMIN);
        $this->assertAccessIsGranted($client, $url);

        $response = $client->getResponse();
        self::assertInstanceOf(BinaryFileResponse::class, $response);
        self::assertSame($filename, $response->getFile()->getBasename());
    }

    public function testImportCustomer(): void
    {
        $client = $this->getClientForAuthenticatedUser(User::ROLE_SUPER_ADMIN);
        $repository = $this->getEntityManager()->getRepository(Customer::class);
        $before = $repository->count([]);

        $this->assertAccessIsGranted($client, '/importer/customer');
        $form = $client->getCrawler()->filter('form[name=import_form]')->form();
        $client->submit($form, [
            'import_form[importFile]' => __DIR__ . '/../../Resources/demo/customer.csv',
        ]);

        $this->assertSuccessResponse($client);
        self::assertGreaterThan($before, $repository->count([]));
    }

    public function testImportWithInvalidFile(): void
    {
        $client = $this->getClientForAuthenticatedUser(User::ROLE_SUPER_ADMIN);
        $repository = $this->getEntityManager()->getRepository(Customer::class);
        $before = $repository->count([]);

        $this->assertAccessIsGranted($client, '/importer/customer');
        $form = $client->getCrawler()->filter('form[name=import_form]')->form();
        $client->submit($form, [
            'import_form[importFile]' => __DIR__ . '/../../Resources/demo/empty.csv',
        ]);

        self::assertSame($before, $repository->count([]));
        self::assertCount(1, $client->getCrawler()->filter('form[name=import_form]'));
    }
}
