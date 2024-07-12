<?php

declare(strict_types=1);

namespace Otd\SudcmsConfigBundle\Controller\Website;

use Sulu\Bundle\WebsiteBundle\Controller\DefaultController;
use Sulu\Component\Content\Compat\StructureInterface;

class ContentController extends DefaultController
{
    protected function getAttributes($attributes, ?StructureInterface $structure = null, $preview = false): array
    {
        $attributes = parent::getAttributes($attributes, $structure, $preview);

        return $attributes;
    }
}
