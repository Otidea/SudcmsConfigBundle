<?php

declare(strict_types=1);

namespace Otd\SudcmsConfigBundle\Content\Types;

use Doctrine\ORM\EntityManagerInterface;
use Otd\SudcmsConfigBundle\Entity\WebsiteSettingsBlocksColors;
use Sulu\Bundle\ReferenceBundle\Application\Collector\ReferenceCollectorInterface;
use Sulu\Bundle\ReferenceBundle\Infrastructure\Sulu\ContentType\ReferenceContentTypeInterface;
use Sulu\Component\Content\Compat\PropertyInterface;
use Sulu\Component\Content\SimpleContentType;

class WebsiteSettingsBlocksColorsPicker extends SimpleContentType implements ReferenceContentTypeInterface
{
    protected $defaultValue;

    public function __construct(private readonly EntityManagerInterface $entityManager)
    {
        parent::__construct('website_settings_blocks_colors_picker');
    }

    public function getContentData(PropertyInterface $property)
    {
        $id = $property->getValue();

        if (!$id) {
            return null;
        }

        $entity = $this->entityManager->getRepository(WebsiteSettingsBlocksColors::class)->find($id);

        if (!$entity) {
            return null;
        }

        return $entity;
    }

    public function getViewData(PropertyInterface $property)
    {
        return [
            'id' => $property->getValue(),
        ];
    }

    public function getReferences(PropertyInterface $property, ReferenceCollectorInterface $referenceCollector, string $propertyPrefix = ''): void
    {
        $id = $property->getValue();
        if (!$id || !\is_int($id)) {
            return;
        }

        $referenceCollector->addReference(
            WebsiteSettingsBlocksColors::RESOURCE_KEY,
            (string) $id,
            $propertyPrefix . $property->getName(),
        );
    }
}
