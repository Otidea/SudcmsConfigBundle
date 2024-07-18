<?php

declare(strict_types = 1);

namespace Otd\SudcmsConfigBundle\Content\Types;

use Otd\SudcmsConfigBundle\Entity\WebsiteSettingsColors;
use Doctrine\ORM\EntityManagerInterface;
use Sulu\Bundle\ReferenceBundle\Application\Collector\ReferenceCollectorInterface;
use Sulu\Bundle\ReferenceBundle\Infrastructure\Sulu\ContentType\ReferenceContentTypeInterface;
use Sulu\Component\Content\Compat\PropertyInterface;
use Sulu\Component\Content\ContentTypeExportInterface;
use Sulu\Component\Content\SimpleContentType;

class SingleColorSelection extends SimpleContentType implements ContentTypeExportInterface, ReferenceContentTypeInterface
{
    public function __construct(private readonly EntityManagerInterface $entityManager)
    {
        parent::__construct('single_color_selection');
    }

    public function getContentData(PropertyInterface $property)
    {
        $id = $property->getValue();
        if (!$id) {
            return null;
        }

        return $this->entityManager->getRepository(WebsiteSettingsColors::class)->find(
            $id,
        )->getName();
    }

    public function getViewData(PropertyInterface $property): array
    {
        $color = $property->getValue();
        if (!$color) {
            return [];
        }

        return [
            'color' => $color,
        ];
    }

    public function getReferences(PropertyInterface $property, ReferenceCollectorInterface $referenceCollector, string $propertyPrefix = ''): void
    {
        $id = $property->getValue();
        if (!$id || !\is_int($id)) {
            return;
        }

        $referenceCollector->addReference(
            WebsiteSettingsColors::RESOURCE_KEY,
            (string) $id,
            $propertyPrefix . $property->getName(),
        );
    }
}
