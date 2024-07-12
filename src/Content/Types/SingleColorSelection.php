<?php

declare(strict_types = 1);

namespace Otd\SudcmsConfigBundle\Content\Types;

use Otd\SudcmsConfigBundle\Entity\WebsiteSettingsColors;
use Doctrine\ORM\EntityManagerInterface;
use Sulu\Component\Content\Compat\PropertyInterface;
use Sulu\Component\Content\ContentTypeExportInterface;
use Sulu\Component\Content\SimpleContentType;

class SingleColorSelection extends SimpleContentType implements ContentTypeExportInterface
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
}
