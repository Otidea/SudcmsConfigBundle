<?php

declare(strict_types=1);

namespace Otd\SudcmsConfigBundle\Content\Types;

use Otd\SudcmsConfigBundle\Entity\WebsiteSettingsBlocksColors;
use Doctrine\ORM\EntityManagerInterface;
use Sulu\Component\Content\Compat\PropertyInterface;
use Sulu\Component\Content\SimpleContentType;

class ColorPickerBlock extends SimpleContentType
{
    protected $defaultValue;

    public function __construct(private readonly EntityManagerInterface $entityManager)
    {
        parent::__construct('color_picker_field');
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
}
