<?php

declare(strict_types = 1);

namespace Otd\SudcmsConfigBundle\Content\Types;

use Doctrine\ORM\EntityManagerInterface;
use Otd\SudcmsConfigBundle\Entity\WebsiteSettingsBlocksStyles;
use Sulu\Bundle\MediaBundle\Entity\MediaInterface;
use Sulu\Bundle\MediaBundle\Media\Manager\MediaManagerInterface;
use Sulu\Bundle\ReferenceBundle\Application\Collector\ReferenceCollectorInterface;
use Sulu\Bundle\ReferenceBundle\Infrastructure\Sulu\ContentType\ReferenceContentTypeInterface;
use Sulu\Component\Content\Compat\PropertyInterface;
use Sulu\Component\Content\ContentTypeExportInterface;
use Sulu\Component\Content\SimpleContentType;

class SingleBlocksStylesSelection extends SimpleContentType implements
    ContentTypeExportInterface,
    ReferenceContentTypeInterface
{
    public function __construct(
        private readonly EntityManagerInterface $entityManager,
        private readonly MediaManagerInterface $mediaManager,
    ) {
        parent::__construct('single_blocks_styles_selection');
    }

    public function getContentData(PropertyInterface $property): ?array
    {
        $id = $property->getValue();

        if (!$id) {
            return null;
        }

        $entity = $this->entityManager->getRepository(WebsiteSettingsBlocksStyles::class)->find($id);

        if (!$entity) {
            return null;
        }

        if (isset($property->getParams()['request_parameters'])
            && isset($property->getParams()['request_parameters']->getValue()['blockType'])) {
            if ($property->getParams()['request_parameters']->getValue()['blockType']->getValue(
                ) !== $entity->getBlockType()) {
                return null;
            }
        }

        $image = $entity->getImage();
        $locale = $property->getStructure()->getLanguageCode();

        return [
            'image' => $image instanceof MediaInterface
                ? $this->mediaManager->getById($image->getId(), $locale)
                : null,
            'twigFile' => $entity->getTwigFile(),
            'animation' => $entity->getAnimation(),
        ];
    }

    public function getViewData(PropertyInterface $property): ?array
    {
        $id = $property->getValue();

        if (!$id) {
            return null;
        }

        $entity = $this->entityManager->getRepository(WebsiteSettingsBlocksStyles::class)->find($id);

        if (!$entity) {
            return null;
        }

        if (isset($property->getParams()['request_parameters'])
            && isset($property->getParams()['request_parameters']->getValue()['blockType'])) {
            if ($property->getParams()['request_parameters']->getValue()['blockType']->getValue(
                ) !== $entity->getBlockType()) {
                return null;
            }
        }

        return [
            'id' => $id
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
            WebsiteSettingsBlocksStyles::RESOURCE_KEY,
            (string)$id,
            $propertyPrefix . $property->getName(),
        );
    }
}
