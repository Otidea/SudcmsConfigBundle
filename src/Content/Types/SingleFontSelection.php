<?php

declare(strict_types = 1);

namespace Otd\SudcmsConfigBundle\Content\Types;

use Otd\SudcmsConfigBundle\Entity\WebsiteSettingsFontsProperties;
use Doctrine\ORM\EntityManagerInterface;
use Sulu\Bundle\ReferenceBundle\Application\Collector\ReferenceCollectorInterface;
use Sulu\Component\Content\Compat\PropertyInterface;
use Sulu\Component\Content\ContentTypeExportInterface;
use Sulu\Component\Content\SimpleContentType;

class SingleFontSelection extends SimpleContentType implements ContentTypeExportInterface
{
    public function __construct(private readonly EntityManagerInterface $entityManager)
    {
        parent::__construct('single_font_selection');
    }

    public function getContentData(PropertyInterface $property)
    {
        $id = $property->getValue();
        if (!$id) {
            return null;
        }

        return $this->entityManager->getRepository(WebsiteSettingsFontsProperties::class)->find(
            $id,
        )->getCssClass();
    }

    public function getViewData(PropertyInterface $property): array
    {
        $font = $property->getValue();
        if (!$font) {
            return [];
        }

        return [
            'font' => $font,
        ];
    }

    public function getReferences(PropertyInterface $property, ReferenceCollectorInterface $referenceCollector, string $propertyPrefix = ''): void
    {
        $id = $property->getValue();
        if (!$id || !\is_int($id)) {
            return;
        }

        $referenceCollector->addReference(
            WebsiteSettingsFontsProperties::RESOURCE_KEY,
            (string) $id,
            $propertyPrefix . $property->getName(),
        );
    }
}
