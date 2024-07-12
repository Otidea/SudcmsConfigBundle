<?php

declare(strict_types=1);

namespace Otd\SudcmsConfigBundle\Content\Types;

use Sulu\Component\Content\ContentTypeExportInterface;
use Sulu\Component\Content\SimpleContentType;

class SingleColorSelector extends SimpleContentType implements ContentTypeExportInterface
{
    public function __construct()
    {
        parent::__construct('single_color_selector');
    }
}
