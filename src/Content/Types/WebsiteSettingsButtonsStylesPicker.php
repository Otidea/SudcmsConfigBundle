<?php

declare(strict_types = 1);

namespace Otd\SudcmsConfigBundle\Content\Types;

use Doctrine\ORM\EntityManagerInterface;
use Otd\SudcmsConfigBundle\Entity\WebsiteSettingsButtonsStyles;
use Sulu\Bundle\ReferenceBundle\Application\Collector\ReferenceCollectorInterface;
use Sulu\Bundle\ReferenceBundle\Infrastructure\Sulu\ContentType\ReferenceContentTypeInterface;
use Sulu\Component\Content\Compat\PropertyInterface;
use Sulu\Component\Content\SimpleContentType;

class WebsiteSettingsButtonsStylesPicker extends SimpleContentType implements ReferenceContentTypeInterface
{
    protected $defaultValue;

    public function __construct(private readonly EntityManagerInterface $entityManager)
    {
        parent::__construct('website_settings_buttons_styles_picker');
    }

    public function getContentData(PropertyInterface $property)
    {
        $id = $property->getValue();
        if (!$id) {
            return null;
        }
        $entity = $this->entityManager->getRepository(WebsiteSettingsButtonsStyles::class)->find($id);

        if (!$entity) {
            return null;
        }

        return [
            'textColor' => $entity->getTextColor()?->getName(),
            'hoverTextColor' => $entity->getHoverTextColor()?->getName(),
            'backgroundColor' => $entity->getBackgroundColor()?->getName(),
            'borderColor' => $entity->getBorderColor()?->getName(),
            'hoverBorderColor' => $entity->getHoverBorderColor()?->getName(),
            'hoverBackgroundColor' => $entity->getHoverBackgroundColor()?->getName(),
            'borderRadius' => $entity->getBorderRadius(),
        ];
    }

    public function getViewData(PropertyInterface $property): ?array
    {
        $id = $property->getValue();
        if (!$id) {
            return [];
        }

        $entity = $this->entityManager->getRepository(WebsiteSettingsButtonsStyles::class)->find($id);

        if (!$entity) {
            return null;
        }

        return [
            'id' => $id,
        ];
    }

    public function getReferences(
        PropertyInterface $property,
        ReferenceCollectorInterface $referenceCollector,
        string $propertyPrefix = '',
    ): void {
        $id = $property->getValue();
        if (!$id || !\is_int($id)) {
            return;
        }

        $referenceCollector->addReference(
            WebsiteSettingsButtonsStyles::RESOURCE_KEY,
            (string)$id,
            $propertyPrefix . $property->getName(),
        );
    }
}
