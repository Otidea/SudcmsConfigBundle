<?php

declare(strict_types = 1);

namespace Otd\SudcmsConfigBundle\Twig;

use Doctrine\ORM\EntityManagerInterface;
use Otd\SudcmsConfigBundle\Entity\WebsiteSettingsBlocks;
use Otd\SudcmsConfigBundle\Entity\WebsiteSettingsColors;
use Otd\SudcmsConfigBundle\Entity\WebsiteSettingsFonts;
use Otd\SudcmsConfigBundle\Entity\WebsiteSettingsFontsProperties;
use Otd\SudcmsConfigBundle\Entity\WebsiteSettingsGeneral;
use Otd\SudcmsConfigBundle\Entity\WebsiteSettingsMenu;
use Twig\Extension\AbstractExtension;
use Twig\Extension\GlobalsInterface;
use Twig\TwigFunction;

class WebsiteSettingsExtension extends AbstractExtension implements GlobalsInterface
{
    public function __construct(private readonly EntityManagerInterface $entityManager)
    {
    }

    public function getGlobals(): array
    {
        return [
            'website_settings' => $this->websiteSettings(),
        ];
    }

    public function getFunctions()
    {
        return [
            new TwigFunction('file_exist', [$this, 'twigFileExist']),
            new TwigFunction('group_params', [$this, 'groupParams']),
        ];
    }

    /**
     * Function to get website settings.
     */
    public function websiteSettings(): array
    {
        $menu = $this->entityManager->getRepository(WebsiteSettingsMenu::class)->findOneBy([]);
        $blocks = $this->entityManager->getRepository(WebsiteSettingsBlocks::class)->findOneBy([]);
        $colors = $this->entityManager->getRepository(WebsiteSettingsColors::class)->findAll();
        $general = $this->entityManager->getRepository(WebsiteSettingsGeneral::class)->findOneBy([]);
        $googleFonts = $this->entityManager->getRepository(WebsiteSettingsFonts::class)->findAll();
        $fonts = $this->entityManager->getRepository(WebsiteSettingsFontsProperties::class)->findAll();

        return [
            'menu' => $menu ?? new WebsiteSettingsMenu(),
            'blocks' => [
                'shape' => $blocks->getShape() ?? 'square',
                'radius' => $blocks->getRadius() ?? '',
                'titleFont' => $blocks->getTitleFont(),
                'titleAlign' => $blocks->getTitleAlign() ?? 'text-left',
                'subTitleFont' => $blocks->getSubTitleFont(),
                'listStyleUlLevel1' => $blocks->getListStyleUlLevel1() ?? 'disc',
                'listStyleUlLevel2' => $blocks->getListStyleUlLevel2() ?? 'disc',
                'listStyleUlLevel3' => $blocks->getListStyleUlLevel3() ?? 'disc',
                'listStyleOlLevel1' => $blocks->getListStyleOlLevel1() ?? 'lower-latin',
                'listStyleOlLevel2' => $blocks->getListStyleOlLevel2() ?? 'lower-latin',
                'listStyleOlLevel3' => $blocks->getListStyleOlLevel3() ?? 'lower-latin',
                'paragraphFont' => $blocks->getParagraphFont(),
            ],
            'colors' => $colors,
            'general' => $general,
            'googleFonts' => $googleFonts,
            'fonts' => $fonts,
            'isRounded' => $blocks && 'rounded' === $blocks->getShape(),
        ];
    }

    /**
     * Function to check if a twig file exists.
     *
     * @param string $file
     */
    public function twigFileExist($file): bool
    {
        return \file_exists(__DIR__ . '/../../templates/blocks/' . $file . '.html.twig');
    }

    /**
     * Function to group params by parent/child.
     */
    public function groupParams(array $data): array
    {
        return $this->transformKeys($data);
    }

    /**
     * Function to transform keys.
     */
    private function transformKeys(array $data): array
    {
        $result = [];

        foreach ($data as $key => $value) {
            // Si la valeur est un tableau, on applique la transformation récursivement
            if (\is_array($value)) {
                $value = $this->transformKeys($value);
            }

            // Vérifier que la clé est une chaîne et qu'elle contient un slash
            if (\is_string($key) && \str_contains($key, '_')) {
                $this->setNestedValue($result, \explode('_', $key), $value);
            } else {
                // Si la clé est un entier ou n'a pas de slash, on l'assigne directement
                $result[$key] = $value;
            }
        }

        return $result;
    }

    /**
     * Function to set nested value.
     *
     * @param mixed $value
     */
    private function setNestedValue(array &$array, array $keys, $value): void
    {
        $key = \array_shift($keys);

        if (empty($keys)) {
            // On est au dernier niveau de clé, on peut assigner la valeur
            $array[$key] = $value;
        } else {
            // Si le sous-tableau n'existe pas, on le crée
            if (!isset($array[$key]) || !\is_array($array[$key])) {
                $array[$key] = [];
            }

            // Appel récursif pour créer les sous-niveaux
            $this->setNestedValue($array[$key], $keys, $value);
        }
    }
}
