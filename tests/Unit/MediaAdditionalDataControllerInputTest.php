<?php

declare(strict_types=1);

namespace Alengo\SuluTranslatedMediaBundle\Tests\Unit;

use Alengo\SuluTranslatedMediaBundle\Controller\Admin\MediaAdditionalDataController;
use Doctrine\ORM\EntityManagerInterface;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Sulu\Component\Security\Authorization\SecurityCheckerInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;

/**
 * PUT writes a translation row for the given locale and the SEO file name into a 255 character column: input that
 * cannot be stored is answered with 400 before anything is loaded or written, not with a database error.
 */
final class MediaAdditionalDataControllerInputTest extends TestCase
{
    #[DataProvider('invalidRequests')]
    public function testInputThatCannotBeStoredIsRejected(string $uri, string $seoFilename): void
    {
        $entityManager = $this->createMock(EntityManagerInterface::class);
        $entityManager->expects(self::never())->method('flush');
        $controller = new MediaAdditionalDataController($entityManager, [], [], $this->createStub(SecurityCheckerInterface::class));

        $this->expectException(BadRequestHttpException::class);

        $controller->putAction(Request::create($uri, 'PUT', server: ['CONTENT_TYPE' => 'application/json'], content: (string) \json_encode(['seoFilename' => $seoFilename])), 1);
    }

    /**
     * @return iterable<string, array{string, string}>
     */
    public static function invalidRequests(): iterable
    {
        yield 'no locale' => ['/x', 'name'];
        yield 'empty locale' => ['/x?locale=', 'name'];
        yield 'locale is no locale code' => ['/x?locale=' . \urlencode("de\n"), 'name'];
        yield 'arbitrary string as locale' => ['/x?locale=anything', 'name'];
    }
}
