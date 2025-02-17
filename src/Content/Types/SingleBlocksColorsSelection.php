<?php

declare(strict_types = 1);

namespace Otd\SudcmsConfigBundle\Content\Types;

use Otd\SudcmsConfigBundle\Entity\WebsiteSettingsBlocksColors;
use Doctrine\ORM\EntityManagerInterface;
use Sulu\Bundle\ReferenceBundle\Application\Collector\ReferenceCollectorInterface;
use Sulu\Bundle\ReferenceBundle\Infrastructure\Sulu\ContentType\ReferenceContentTypeInterface;
use Sulu\Component\Content\Compat\PropertyInterface;
use Sulu\Component\Content\ContentTypeExportInterface;
use Sulu\Component\Content\SimpleContentType;

class SingleBlocksColorsSelection extends SimpleContentType implements ContentTypeExportInterface,
                                                                       ReferenceContentTypeInterface
{
    public function __construct(private readonly EntityManagerInterface $entityManager)
    {
        parent::__construct('single_blocks_colors_selection');
    }

    public function getContentData(PropertyInterface $property): ?array
    {
        $id = $property->getValue();
        if (!$id) {
            return null;
        }

        $entity = $this->entityManager->getRepository(WebsiteSettingsBlocksColors::class)->find($id);

        if (!$entity) {
            return null;
        }

        return [
            'titleColor' => $entity->getTitleColor()->getName(),
            'subTitleColor' => $entity->getSubTitleColor()->getName(),
            'backgroundParagraphColor' => $entity->getBackgroundParagraphColor()->getName(),
            'paragraphColor' => $entity->getParagraphColor()->getName(),
            'backgroundColor' => $entity->getBackgroundColor()->getName(),
        ];
    }

    public function getViewData(PropertyInterface $property): array
    {
        $styleId = $property->getValue();

        if (!$styleId) {
            return [];
        }

        return [
            'style' => $styleId,
        ];
    }

    public function getReferences(
        PropertyInterface $property,
        ReferenceCollectorInterface $referenceCollector,
        string $propertyPrefix = ''
    ): void {
        $id = $property->getValue();
        if (!$id || !\is_int($id)) {
            return;
        }

        $referenceCollector->addReference(
            WebsiteSettingsBlocksColors::RESOURCE_KEY,
            (string)$id,
            $propertyPrefix . $property->getName(),
        );
    }
}
