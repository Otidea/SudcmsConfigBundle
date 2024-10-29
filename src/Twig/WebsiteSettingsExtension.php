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

    public function getFunctions()
    {
        return [
            new TwigFunction('file_exist', [$this, 'twigFileExist']),
        ];
    }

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

    public function getGlobals(): array
    {
        return [
            'website_settings' => $this->websiteSettings(),
        ];
    }

    public function twigFileExist($file): bool
    {
        return \file_exists(__DIR__ . '/../../templates/blocks/' . $file . '.html.twig');
    }
}
