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
     *
     * @return array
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
            'blocks' => $blocks,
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
     * @return bool
     */
    public function twigFileExist($file): bool
    {
        return \file_exists(__DIR__ . '/../../templates/blocks/' . $file . '.html.twig');
    }

    /**
     * Function to group params by parent/child.
     *
     * @param array $data
     * @return array
     */
    public function groupParams(array $data): array
    {
        $result = [];

        foreach ($data as $key => $value) {
            if (\str_contains($key, '/')) {
                [$parentKey, $childKey] = \explode('/', $key, 2);

                if (!isset($result[$parentKey])) {
                    $result[$parentKey] = [];
                }

                $result[$parentKey][$childKey] = $value;
            } else {
                $result[$key] = $value;
            }
        }

        return $result;
    }
}
