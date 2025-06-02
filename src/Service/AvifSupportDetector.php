<?php

namespace Otd\SudcmsConfigBundle\Service;

class AvifSupportDetector
{
    public function isSupported(): bool
    {
        // GD
        if (function_exists('gd_info')) {
            $gd = gd_info();
            if (!empty($gd['AVIF Support'])) {
                return true;
            }
        }

        // Imagick
        if (class_exists(\Imagick::class)) {
            $formats = \Imagick::queryFormats();;
            if (in_array('AVIF', $formats)) {
                return true;
            }
        }

        return false;
    }
}
