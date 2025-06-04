<?php

namespace Otd\SudcmsConfigBundle\Twig;

use Twig\Extension\AbstractExtension;
use Twig\TwigFilter;

class SlugifyExtension extends AbstractExtension
{
    public function getFilters(): array
    {
        return [
            new TwigFilter('slugify', [$this, 'slugify']),
            new \Twig\TwigFilter('sanitize_url', [$this, 'sanitizeUrl']),
        ];
    }

    public function slugify(string $text): string
    {
        $text = iconv('UTF-8', 'ASCII//TRANSLIT', $text);
        $text = preg_replace('/[^a-zA-Z0-9]+/', '-', $text);
        $text = strtolower(trim($text, '-'));

        return $text;
    }

    public function sanitizeUrl(string $value): string
    {
        // Supprimer les caractères invisibles / de contrôle UTF-8
        $value = preg_replace('/[\x00-\x1F\x7F\x{00AD}\x{200B}-\x{200D}\x{FEFF}]/u', '', $value);

        // Supprimer les espaces non standards aussi (genre `NO-BREAK SPACE`, etc.)
        return preg_replace('/[\x{00A0}\x{1680}\x{180E}\x{2000}-\x{200A}\x{202F}\x{205F}\x{3000}]/u', ' ', $value);
    }
}
