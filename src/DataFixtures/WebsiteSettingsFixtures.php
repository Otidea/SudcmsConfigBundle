<?php

declare(strict_types = 1);

namespace Otd\SudcmsConfigBundle\DataFixtures;

use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Bundle\FixturesBundle\FixtureGroupInterface;
use Doctrine\Persistence\ObjectManager;
use Otd\SudcmsConfigBundle\Entity\WebsiteSettingsBlocks;
use Otd\SudcmsConfigBundle\Entity\WebsiteSettingsColors;
use Otd\SudcmsConfigBundle\Entity\WebsiteSettingsGeneral;
use Otd\SudcmsConfigBundle\Entity\WebsiteSettingsMenu;
use Sulu\Bundle\MediaBundle\Entity\Collection;
use Sulu\Bundle\MediaBundle\Entity\CollectionInterface;
use Sulu\Bundle\MediaBundle\Entity\CollectionMeta;
use Sulu\Bundle\MediaBundle\Media\Storage\StorageInterface;
use Sulu\Bundle\SecurityBundle\Entity\User;
use Symfony\Component\Console\Output\ConsoleOutput;

class WebsiteSettingsFixtures extends Fixture implements FixtureGroupInterface
{
    private User $user;

    public function __construct(private readonly StorageInterface $storage)
    {
    }

    public static function getGroups(): array
    {
        return ['website_settings'];
    }

    public function load(ObjectManager $manager): void
    {
        $output = new ConsoleOutput();

        // On récupère l'utilisateur otidea
        $user = $manager->getRepository(User::class)->findOneBy(['username' => 'otidea']) ?? $manager->getRepository(
            User::class,
        )->findOneBy(['username' => 'Otidea']);

        if (!$user) {
            $output->writeln(
                '<error>L\'utilisateur otidea n\'existe pas. Veuillez injecter les fixtures SULU.</error>',
            );

            return;
        }

        $this->user = $user;

        // Paramètres des couleurs de base
        $this->colorSettings($manager);

        // Paramètres généraux
        $this->generalSettings($manager);

        // Paramètres du menu
        $this->menuSettings($manager);

        // Paramètres généraux des blocks
        $this->blocksSettings($manager);

        // Dossier de médias pour les paramètres du site
        $websiteSettingsCollection = $manager->getRepository(Collection::class)->findOneBy(
            ['key' => 'website_settings'],
        );
        if (!$websiteSettingsCollection) {
            $this->mediaFolers(
                $manager,
                'website_settings',
                'system_collections',
                ['en' => 'Website settings', 'fr' => 'Paramètres du site'],
            );
        }
    }

    private function colorSettings(ObjectManager $manager): void
    {
        $colorSettings = $manager->getRepository(WebsiteSettingsColors::class)->findOneBy([]);

        if (!$colorSettings) {
            $colors = [
                'custom-color-1' => '#ffffff',
                'custom-color-2' => '#000000',
            ];

            foreach ($colors as $key => $color) {
                $colorSettings = new WebsiteSettingsColors();
                $colorSettings->setName($key);
                $colorSettings->setHexadecimalColor($color);
                $colorSettings->setCreated(new \DateTime());
                $colorSettings->setChanged(new \DateTime());
                $colorSettings->setCreator($this->user);
                $colorSettings->setChanger($this->user);
                $manager->persist($colorSettings);
            }

            $manager->flush();
        }
    }

    private function generalSettings(ObjectManager $manager): void
    {
        $generalSettings = $manager->getRepository(WebsiteSettingsGeneral::class)->findOneBy([]);

        if (!$generalSettings) {
            $white = $manager->getRepository(WebsiteSettingsColors::class)->findOneBy(['name' => 'custom-color-1']);
            $black = $manager->getRepository(WebsiteSettingsColors::class)->findOneBy(['name' => 'custom-color-2']);
            $generalSettings = new WebsiteSettingsGeneral();
            $generalSettings->setServerNode(false);
            $generalSettings->setBreadcrumb(true);
            $generalSettings->setBackgroundColor($white ?? null);
            $generalSettings->setTextColor($black ?? null);
            $generalSettings->setLinkColor($black ?? null);
            $generalSettings->setDefaultBreadcrumbColor($black ?? null);
            $generalSettings->setDefaultTitleColor($black ?? null);
            $generalSettings->setSecondLinkColor($black ?? null);
            $generalSettings->setFancyboxDuration(10);
            $generalSettings->setFancyboxShowDots(true);
            $generalSettings->setFancyboxShowProgress(false);
            $generalSettings->setCreated(new \DateTime());
            $generalSettings->setChanged(new \DateTime());
            $generalSettings->setCreator($this->user);
            $generalSettings->setChanger($this->user);
            $manager->persist($generalSettings);
            $manager->flush();
        }
    }

    private function menuSettings(ObjectManager $manager): void
    {
        $websiteSettingsMenu = $manager->getRepository(WebsiteSettingsMenu::class)->findOneBy([]);

        if (!$websiteSettingsMenu) {
            $websiteSettingsMenu->setAnimationMenu('right-to-left');
            $websiteSettingsMenu->setTypeMenu('full_screen_columns_menu');
            $websiteSettingsMenu->setActivateClickParentPageMenu(false);
            $websiteSettingsMenu->setNbChildInMenu(3);

            $manager->persist($websiteSettingsMenu);
            $manager->flush();
        }
    }

    private function blocksSettings(ObjectManager $manager): void
    {
        $websiteSettingsBlocks = $manager->getRepository(WebsiteSettingsBlocks::class)->findOneBy([]);

        if (!$websiteSettingsBlocks) {
            $websiteSettingsBlocks->setTitleFont(null);
            $websiteSettingsBlocks->setSubTitleFont(null);
            $websiteSettingsBlocks->setParagraphFont(null);
            $websiteSettingsBlocks->setShape('square');
            $websiteSettingsBlocks->setRadius(null);
            $websiteSettingsBlocks->setTitleAlign('text-left');
            $websiteSettingsBlocks->setListStyleUlLevel1('disc');
            $websiteSettingsBlocks->setListStyleUlLevel2('circle');
            $websiteSettingsBlocks->setListStyleOlLevel1('decimal');
            $websiteSettingsBlocks->setListStyleOlLevel2('lower-alpha');
            $websiteSettingsBlocks->setListStyleOlLevel3('lower-roman');

            $manager->persist($websiteSettingsBlocks);
            $manager->flush();
        }
    }

    private function mediaFolers(
        ObjectManager $manager,
        string $collectionKey,
        string $parentCollectionKey,
        array $translations,
    ): CollectionInterface {
        if (!empty($translations)) {
            $systemCollections = $manager->getRepository(Collection::class)->findOneBy(['key' => $parentCollectionKey]);

            $collection = new Collection();
            $collection->setKey($collectionKey);
            $collection->setDepth($systemCollections ? $systemCollections->getDepth() + 1 : 0);
            $collection->setParent($systemCollections ?? null);
            $collection->setType($systemCollections ? $systemCollections->getType() : 1);

            $manager->persist($collection);

            foreach ($translations as $locale => $title) {
                $collectionMeta = new CollectionMeta();
                $collectionMeta->setTitle($title);
                $collectionMeta->setLocale($locale);
                $collectionMeta->setCollection($collection);

                $manager->persist($collectionMeta);

                if ('en' === $locale) {
                    $collection->setDefaultMeta($collectionMeta);
                }
            }

            $manager->flush();
        } else {
            throw new \RuntimeException('Translations not found');
        }

        return $collection;
    }
}
