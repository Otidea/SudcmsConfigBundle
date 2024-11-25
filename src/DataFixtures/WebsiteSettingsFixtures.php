<?php

declare(strict_types = 1);

namespace Otd\SudcmsConfigBundle\DataFixtures;

use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Bundle\FixturesBundle\FixtureGroupInterface;
use Doctrine\Persistence\ObjectManager;
use Otd\SudcmsConfigBundle\Entity\WebsiteSettingsBlocksStyles;
use Otd\SudcmsConfigBundle\Entity\WebsiteSettingsMenu;
use Sulu\Bundle\MediaBundle\Entity\Collection;
use Sulu\Bundle\MediaBundle\Entity\CollectionInterface;
use Sulu\Bundle\MediaBundle\Entity\CollectionMeta;
use Sulu\Bundle\MediaBundle\Entity\File;
use Sulu\Bundle\MediaBundle\Entity\FileVersion;
use Sulu\Bundle\MediaBundle\Entity\FileVersionMeta;
use Sulu\Bundle\MediaBundle\Entity\Media;
use Sulu\Bundle\MediaBundle\Entity\MediaType;
use Sulu\Bundle\MediaBundle\Media\Storage\StorageInterface;
use Sulu\Bundle\SecurityBundle\Entity\User;
use Symfony\Component\Console\Output\ConsoleOutput;
use Symfony\Component\Finder\Finder;
use Symfony\Component\HttpFoundation\File\UploadedFile;

class WebsiteSettingsFixtures extends Fixture implements FixtureGroupInterface
{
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

        // Paramètres du menu
        $existingWebsiteSettingsMenu = $manager->getRepository(WebsiteSettingsMenu::class)->findAll();
        if (!$existingWebsiteSettingsMenu) {
            $this->menuSettings($manager);
        }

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

    private function menuSettings(ObjectManager $manager): void
    {
        $websiteSettingsMenu = new WebsiteSettingsMenu();
        $websiteSettingsMenu->setAnimationMenu('right-to-left');
        $websiteSettingsMenu->setTypeMenu('burger');
        $websiteSettingsMenu->setActivateClickParentPageMenu(false);
        $websiteSettingsMenu->setNbChildInMenu(3);

        $manager->persist($websiteSettingsMenu);
        $manager->flush();
    }

    private function mediaFolers(
        ObjectManager $manager,
        $collectionKey,
        $parentCollectionKey,
        $translations,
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
