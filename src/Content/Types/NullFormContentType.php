<?php

namespace Otd\SudcmsConfigBundle\Content\Types;

use Sulu\Component\Content\Compat\PropertyInterface;
use Sulu\Component\Content\SimpleContentType;

class NullFormContentType extends SimpleContentType
{
    public function __construct()
    {
        parent::__construct('single_form_selection', null);
    }

    public function getContentData(PropertyInterface $property)
    {
        return null;
    }

    public function getViewData(PropertyInterface $property)
    {
        return [];
    }
}
