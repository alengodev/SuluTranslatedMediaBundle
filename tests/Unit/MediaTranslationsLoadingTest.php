<?php

declare(strict_types=1);

namespace Alengo\SuluTranslatedMediaBundle\Tests\Unit;

use Alengo\SuluTranslatedMediaBundle\Entity\Media;
use Doctrine\ORM\Mapping\AssociationMapping;
use Doctrine\ORM\Mapping\ClassMetadata;
use Doctrine\ORM\Mapping\Driver\AttributeDriver;
use Doctrine\Persistence\Mapping\RuntimeReflectionService;
use PHPUnit\Framework\TestCase;

/**
 * A website page reads the translations of every image it renders (translated SEO file name).
 * Loaded lazily, that is one query per image. Doctrine loads an EAGER one-to-many collection
 * for all entities of a result in one batched query instead, but only while the collection is
 * not indexed (`indexBy`): an indexed one is loaded per entity again.
 */
final class MediaTranslationsLoadingTest extends TestCase
{
    public function testMediaTranslationsAreBatchLoadedTogetherWithTheMedia(): void
    {
        $mapping = $this->mediaTranslationsMapping();

        self::assertSame(ClassMetadata::ONE_TO_MANY, $mapping->type());
        self::assertSame(ClassMetadata::FETCH_EAGER, $mapping->fetch);
        self::assertFalse($mapping->isIndexed(), 'An indexed collection is loaded per media, not batched.');
    }

    private function mediaTranslationsMapping(): AssociationMapping
    {
        $metadata = new ClassMetadata(Media::class);
        $metadata->initializeReflection(new RuntimeReflectionService());

        (new AttributeDriver([\dirname(__DIR__, 2) . '/src/Entity'], true))
            ->loadMetadataForClass(Media::class, $metadata);

        return $metadata->getAssociationMapping('mediaTranslations');
    }
}
